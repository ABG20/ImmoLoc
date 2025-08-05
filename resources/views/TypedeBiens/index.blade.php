<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
  <title>Liste des Types de Biens</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

  <!-- Conteneur principal -->
  <div class="max-w-6xl mx-auto py-10 px-4">

    <!-- En-tête -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Liste des Types de Biens</h1>
      <a href=" {{ route('typedeBiens.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">+ Ajouter un type</a>
    </div>

    <!-- Tableau -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
      <table class="min-w-full text-sm text-left text-gray-700">
        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
          <tr>
            <th class="px-6 py-4">#</th>
            <th class="px-6 py-4">Nom du type</th>
            <th class="px-6 py-4"> Description</th>
            <th class="px-6 py-4 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">

          <!-- Exemple de ligne -->
          @foreach ($typedeBiens as $typedeBien)
          <tr>
            <td class="px-6 py-4 font-medium text-gray-900">{{ $loop->iteration }}</td>
            <td class="px-6 py-4">{{ $typedeBien->nom }}</td>
            <td class="px-6 py-4">{{ $typedeBien->description }}</td>
            <td class="px-6 py-4 text-center">
              <a href="{{ route('typedeBiens.edit', $typedeBien->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold mr-4">Modifier</a>
              <form action="{{ route('typedeBiens.destroy', $typedeBien->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Supprimer</button>
              </form>
            </td>
          </tr>
          @endforeach



          <!-- Ajoute d'autres lignes dynamiquement selon tes données -->

        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
