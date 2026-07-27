<div x-data="{
    saveProfile(){
        // Di sini Anda bisa menambahkan AJAX untuk update ke server
        console.log('Saving profile...');
    }
}">
    <div class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">Personal Information</h4>
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                    <div>
                        <p class="mb-2 text-xs text-gray-500">First Name</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-white"><p>{{ $user->first_name }}</p></p>
                    </div>
                    
                    <div>
                        <p class="mb-2 text-xs text-gray-500">Email address</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="mb-2 text-xs text-gray-500">Phone</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $user->phone ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            <button class="edit-button" @click="$dispatch('open-profile-info-modal')">Edit</button>
        </div>
    </div>

    <x-ui.modal x-data="{ open: false }" @open-profile-info-modal.window="open = true" :isOpen="false" class="max-w-[700px]">
        <form action="{{ route('profile.update') }}" method="POST" class="flex flex-col p-6">
            @csrf
            @method('PATCH')
            
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                <div>
                    <label>First Name</label>
                    <input type="text" name="first_name" value="{{ $user->first_name }}" class="w-full h-11 border rounded-lg px-4">
                </div>
                <div>
                    <label>Last Name</label>
                    <input type="text" name="last_name" value="{{ $user->last_name }}" class="w-full h-11 border rounded-lg px-4">
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $user->email }}" class="w-full h-11 border rounded-lg px-4">
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="open = false" class="px-4 py-2 border rounded-lg">Close</button>
                <button type="submit" class="px-4 py-2 bg-brand-500 text-white rounded-lg">Save Changes</button>
            </div>
        </form>
    </x-ui.modal>
</div>