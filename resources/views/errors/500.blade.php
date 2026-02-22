<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center p-4">
    <div id="error-container" class="max-w-2xl w-full bg-white rounded-xl shadow-lg p-8 border border-gray-200">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">500 Server Error</h1>
            <p class="text-gray-600">Something went wrong on our servers.</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-4 mb-6 border border-gray-200 overflow-x-auto relative group">
            <div class="flex justify-between items-center mb-2">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Error Details</h3>
                <span class="text-xs text-gray-400">Visible to Developers</span>
            </div>
            <pre id="error-details" class="text-xs text-red-600 font-mono whitespace-pre-wrap break-all bg-white p-3 rounded border border-gray-100 shadow-inner max-h-48 overflow-y-auto">
@if(isset($exception))
{{ $exception->getMessage() }}
File: {{ $exception->getFile() }}
Line: {{ $exception->getLine() }}
@else
Unknown error occurred. No exception details available.
@endif
            </pre>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-6">
            <button onclick="copyError()" class="flex items-center justify-center px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium text-sm group">
                <svg class="w-4 h-4 mr-2 text-gray-500 group-hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                Copy Details
            </button>
            
            <button onclick="takeScreenshot()" class="flex items-center justify-center px-4 py-2.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors font-medium text-sm group">
                <svg class="w-4 h-4 mr-2 text-blue-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Screenshot
            </button>

            <button onclick="sendEmail()" class="flex items-center justify-center px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium text-sm shadow-sm hover:shadow">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Email Developer
            </button>
        </div>
        
        <div class="text-center border-t border-gray-100 pt-6">
             <a href="{{ url('/') }}" class="inline-flex items-center text-gray-500 hover:text-gray-800 transition-colors text-sm font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Return to Home
             </a>
        </div>
    </div>

    <script>
        function copyError() {
            const errorText = document.getElementById('error-details').innerText;
            navigator.clipboard.writeText(errorText).then(() => {
                const btn = document.querySelector('button[onclick="copyError()"]');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<span class="text-green-600 flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Copied!</span>';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                }, 2000);
            }).catch(err => {
                console.error('Failed to copy: ', err);
                alert('Failed to copy to clipboard.');
            });
        }

        function takeScreenshot() {
            const element = document.getElementById('error-container');
            const btn = document.querySelector('button[onclick="takeScreenshot()"]');
            
            // Visual feedback
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="flex items-center"><svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Capturing...</span>';
            
            html2canvas(element, {
                backgroundColor: '#f3f4f6', // Match body bg
                scale: 2, // Retinas
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'error-report-' + Date.now() + '.png';
                link.href = canvas.toDataURL();
                link.click();
                
                btn.innerHTML = originalText;
            }).catch(err => {
                console.error('Screenshot failed:', err);
                btn.innerHTML = originalText;
                alert('Screenshot failed.');
            });
        }

        function sendEmail() {
            const errorText = document.getElementById('error-details').innerText;
            const subject = encodeURIComponent('Error Report: 500 Server Error');
            const body = encodeURIComponent("I encountered the following error:\n\n" + errorText + "\n\n(Please check the attached screenshot if available)");
            window.location.href = `mailto:mdarh411@gmail.com?subject=${subject}&body=${body}`;
        }
    </script>
</body>
</html>