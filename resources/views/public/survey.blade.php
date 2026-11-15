<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survei Kepuasan Layanan {{ $ticket->department }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-indigo-600 p-6 text-white text-center">
            <h1 class="text-2xl font-bold">Survei Kepuasan {{ $ticket->department }}</h1>
            <p class="text-indigo-100 mt-1">Tiket #{{ $ticket->id }} - {{ $ticket->title }}</p>
        </div>
        
        <form action="{{ route('public.survey.submit', $ticket->token) }}" method="POST" class="p-8 space-y-8">
            @csrf
            
            @php
                $dept = $ticket->department;
                $questions = [
                    'rating_kepuasan' => '1. Bagaimana Tingkat Kepuasan Hasil Pengerjaan?',
                    'rating_respon' => "2. Bagaimana Respon Perbaikan $dept?",
                    'rating_kualitas' => "3. Bagaimana Kualitas Pekerjaan $dept?"
                ];
            @endphp

            @foreach($questions as $name => $question)
            <div>
                <label class="block text-gray-700 font-semibold mb-4 text-center">{{ $question }}</label>
                <div class="flex justify-between items-center px-2">
                    @for($i = 1; $i <= 5; $i++)
                    <label class="flex flex-col items-center space-y-2 cursor-pointer group">
                        <input type="radio" name="{{ $name }}" value="{{ $i }}" class="sr-only peer" required>
                        <div class="w-12 h-12 flex items-center justify-center rounded-full border-2 border-gray-200 text-gray-400 group-hover:border-indigo-400 peer-checked:border-indigo-600 peer-checked:bg-indigo-600 peer-checked:text-white transition-all duration-200">
                            {{ $i }}
                        </div>
                        <span class="text-xs text-gray-400 group-hover:text-indigo-600 peer-checked:text-indigo-600 font-medium">
                            @if($i == 1) Buruk @elseif($i == 5) Sangat Puas @endif
                        </span>
                    </label>
                    @endfor
                </div>
            </div>
            @endforeach

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg transition-colors duration-200 flex items-center justify-center space-x-2">
                <span>Kirim Feedback</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </form>
    </div>
</body>
</html>
