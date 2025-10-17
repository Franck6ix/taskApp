
<!--FORM-SECTION-->
<form action="{{ route('task.store') }}" method="post">
<div class="bg-white rounded-lg shadow-lg p-6 md-6">
    <div class="flex gap-2">
        
            @csrf
            
            
            <input type="text" class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" name="description" placeholder="Saisir une tache">

            <button class="bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium transition" type="submit" >Ajouter</button>
            
            <p class ="text-sm text-gray-400 mt-2">
            <br>
                @error('description')
                {{$message}}
                @enderror
            
            </p>
    </div>
    

</div>
</form>

