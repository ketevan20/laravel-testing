<x-layout>
    <form action="/ideas" method="POST" class="mt-6">
        @csrf
        <div class="col-span-full">
            <label for="description" class="block text-sm/6 font-medium text-white">Create New Idea</label>
            <div class="mt-2">
                <textarea name="description" id="description" rows="3" class="textarea w-full @error('description') textarea-error @enderror">{{ old('description') }}</textarea>
                
                <x-forms.error name='description' />
            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea you want to save for later?</p>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn">Save</button>
        </div>
    </form>
</x-layout>