<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public $filterType = 'daily'; // daily, weekly, monthly, yearly, custom
    public $customStartDate;
    public $customEndDate;

    public function mount()
    {
        $this->customStartDate = Carbon::now()->subDays(29)->format('Y-m-d');
        $this->customEndDate = Carbon::now()->format('Y-m-d');
    }

    public function updatedFilterType()
    {
        $this->dispatch('update-chart', data: $this->getChartData());
    }

    public function updatedCustomStartDate()
    {
        if ($this->filterType === 'custom') {
            $this->dispatch('update-chart', data: $this->getChartData());
        }
    }

    public function updatedCustomEndDate()
    {
        if ($this->filterType === 'custom') {
            $this->dispatch('update-chart', data: $this->getChartData());
        }
    }

    public function render()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // General Stats
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')
            ->where(function($q) {
                $q->where('source', '!=', 'pos')->orWhereNull('source');
            })
            ->count();

        // Sales Logic
        $dailySell = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        $dailyRevenue = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');

        $dailyProfit = OrderItem::whereHas('order', function($q) use ($today) {
                $q->whereDate('created_at', $today)->where('status', 'completed');
            })
            ->with('product')
            ->get()
            ->sum(function($item) {
                $purchasePrice = $item->product?->purchase_price ?? 0;
                return ($item->price - $purchasePrice) * $item->quantity;
            });

        $monthlySell = Order::where('created_at', '>=', $startOfMonth)
            ->where('status', 'completed')
            ->count();

        $monthlyRevenue = Order::where('created_at', '>=', $startOfMonth)
            ->where('status', 'completed')
            ->sum('total_amount');

        $monthlyProfit = OrderItem::whereHas('order', function($q) use ($startOfMonth) {
                $q->where('created_at', '>=', $startOfMonth)->where('status', 'completed');
            })
            ->with('product')
            ->get()
            ->sum(function($item) {
                $purchasePrice = $item->product?->purchase_price ?? 0;
                return ($item->price - $purchasePrice) * $item->quantity;
            });

        $yearlySell = Order::whereYear('created_at', $today->year)
            ->where('status', 'completed')
            ->count();

        $yearlyRevenue = Order::whereYear('created_at', $today->year)
            ->where('status', 'completed')
            ->sum('total_amount');

        $yearlyProfit = OrderItem::whereHas('order', function($q) use ($today) {
                $q->whereYear('created_at', $today->year)->where('status', 'completed');
            })
            ->with('product')
            ->get()
            ->sum(function($item) {
                $purchasePrice = $item->product?->purchase_price ?? 0;
                return ($item->price - $purchasePrice) * $item->quantity;
            });

        // Chart Data
        $chartData = $this->getChartData();

        return view('livewire.admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'dailySell',
            'dailyRevenue',
            'dailyProfit',
            'monthlySell',
            'monthlyRevenue',
            'monthlyProfit',
            'yearlySell',
            'yearlyRevenue',
            'yearlyProfit',
            'chartData'
        ))->layout('layouts.admin');
    }

    public function getChartData()
    {
        $days = [];
        $sales = [];
        $revenue = [];

        if ($this->filterType === 'daily') {
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $days[] = $date->format('M d');

                $data = Order::whereDate('created_at', $date)
                    ->where('status', 'completed')
                    ->selectRaw('count(*) as count, sum(total_amount) as total')
                    ->first();

                $sales[] = $data->count ?? 0;
                $revenue[] = $data->total ?? 0;
            }
        } elseif ($this->filterType === 'weekly') {
            for ($i = 11; $i >= 0; $i--) {
                $start = Carbon::now()->subWeeks($i)->startOfWeek();
                $end = Carbon::now()->subWeeks($i)->endOfWeek();
                $days[] = $start->format('d M') . ' - ' . $end->format('d M');

                $data = Order::whereBetween('created_at', [$start, $end])
                    ->where('status', 'completed')
                    ->selectRaw('count(*) as count, sum(total_amount) as total')
                    ->first();

                $sales[] = $data->count ?? 0;
                $revenue[] = $data->total ?? 0;
            }
        } elseif ($this->filterType === 'monthly') {
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $days[] = $date->format('M Y');

                $data = Order::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->where('status', 'completed')
                    ->selectRaw('count(*) as count, sum(total_amount) as total')
                    ->first();

                $sales[] = $data->count ?? 0;
                $revenue[] = $data->total ?? 0;
            }
        } elseif ($this->filterType === 'yearly') {
            for ($i = 4; $i >= 0; $i--) {
                $date = Carbon::now()->subYears($i);
                $days[] = $date->format('Y');

                $data = Order::whereYear('created_at', $date->year)
                    ->where('status', 'completed')
                    ->selectRaw('count(*) as count, sum(total_amount) as total')
                    ->first();

                $sales[] = $data->count ?? 0;
                $revenue[] = $data->total ?? 0;
            }
        } elseif ($this->filterType === 'custom') {
            $start = Carbon::parse($this->customStartDate);
            $end = Carbon::parse($this->customEndDate);

            while ($start->lte($end)) {
                $days[] = $start->format('M d');

                $data = Order::whereDate('created_at', $start)
                    ->where('status', 'completed')
                    ->selectRaw('count(*) as count, sum(total_amount) as total')
                    ->first();

                $sales[] = $data->count ?? 0;
                $revenue[] = $data->total ?? 0;

                $start->addDay();
            }
        }

        return [
            'labels' => $days,
            'sales' => $sales,
            'revenue' => $revenue
        ];
    }
}
