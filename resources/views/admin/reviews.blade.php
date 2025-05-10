<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Avis - Entreprise Duval</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#3B82F6',
                        accent: '#F59E0B',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-primary text-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold">Administration - Entreprise Duval</h1>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.logout') }}" class="text-sm px-3 py-1 bg-white/20 hover:bg-white/30 rounded transition">Déconnexion</a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-primary mb-4">Gestion des Avis Clients</h2>
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-3 px-4 text-left text-gray-700 font-medium">Nom</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-medium">Note</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-medium">Commentaire</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-medium">Date</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($reviews as $review)
                            <tr>
                                <td class="py-4 px-4">{{ $review->name }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex text-yellow-400">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <span>★</span>
                                            @else
                                                <span class="text-gray-300">★</span>
                                            @endif
                                        @endfor
                                    </div>
                                </td>
                                <td class="py-4 px-4">{{ Str::limit($review->comment, 50) }}</td>
                                <td class="py-4 px-4">{{ $review->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-4 px-4">
                                    <form action="{{ route('admin.reviews.delete', $review->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet avis ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 px-4 text-center text-gray-500">Aucun avis disponible</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="/" class="text-primary hover:underline">Retour au site</a>
        </div>
    </main>
</body>
</html> 