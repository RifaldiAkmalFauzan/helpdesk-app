<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - Survei IT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-10 text-center space-y-6">
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        
        <div class="space-y-2">
            <h1 class="text-3xl font-bold text-gray-900">Terima Kasih!</h1>
            <p class="text-gray-500">Feedback Anda telah kami terima. Penilaian Anda sangat berharga untuk meningkatkan kualitas layanan kami.</p>
        </div>

        <div class="pt-4">
            <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-600">
                Tiket #{{ $ticket->id }} kini telah ditutup secara resmi.
            </div>
        </div>
    </div>
</body>
</html>
