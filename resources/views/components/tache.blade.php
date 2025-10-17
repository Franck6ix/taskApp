<div class="flex items-center justify-between p-4 border-b border-gray-200 hover:bg-gray-50 transition">
                    <div class="flex-1">
                        <span class="text-gray-800 font-medium">{{ $task->description }}</span>
                        <span class="ml-3 bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full">Valider</span>
                    </div>
                    <div class="flex gap-2 ml-4">

                        <form action ="{{ route('task.update',$task) }}" method="post">

    @csrf

    @method('put')


                        <button class="p-2 hover:bg-green-100 rounded-lg transition hover:scale-110" title="Valider">
                            <i class="fas fa-check-circle text-green-600 text-lg"></i>
                        </button>
                        </form>
<form action ="{{ route('task.destroy',$task) }}" method="post">

@csrf

@method('delete')

                        <button class="p-2 hover:bg-red-100 rounded-lg transition hover:scale-110" title="Supprimer">
                            <i class="fas fa-trash-alt text-red-600 text-lg"></i>
                        </button>
</form>
                    </div>
                </div>

<br>


{{-- Formulaire pour validation d'une tache--}}

    {{ $task->state }}

<button type="submit"> Valider</button>

</form>

{{-- Formulaire pour suppression d'une tache--}}



{{ $task->state }}

<button type="submit"> Supprimer</button>

</form>