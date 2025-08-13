@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name', $client->name ?? '') }}"
               class="mt-1 block w-full border-gray-300 rounded-md" required>
        @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $client->email ?? '') }}"
               class="mt-1 block w-full border-gray-300 rounded-md" required>
        @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
    <label class="block text-sm font-medium text-gray-700">Password</label>
    <input type="password" name="password" 
           class="mt-1 block w-full border-gray-300 rounded-md" 
           {{ isset($client) ? '' : 'required' }}>
    @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
        <input type="password" name="password_confirmation" 
            class="mt-1 block w-full border-gray-300 rounded-md" 
            {{ isset($client) ? '' : 'required' }}>
    </div>


    <div>
        <label class="block text-sm font-medium text-gray-700">Category</label>
        <select name="category_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
            <option value="">-- choose --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $client->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Activity</label>
        <select name="activity_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
            <option value="">-- choose --</option>
            @foreach($activities as $activity)
                <option value="{{ $activity->id }}"
                    @selected(old('activity_id', $client->activity_id ?? '') == $activity->id)>
                    {{ $activity->name }}
                </option>
            @endforeach
        </select>
        @error('activity_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Address</label>
        <input type="text" name="address" value="{{ old('address', $client->address ?? '') }}"
               class="mt-1 block w-full border-gray-300 rounded-md">
        @error('address') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex justify-end">
    <a href="{{ route('admin.clients.index') }}" class="px-4 py-2 bg-gray-200 rounded mr-2">Cancel</a>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
        {{ $submitLabel }}
    </button>
</div>
