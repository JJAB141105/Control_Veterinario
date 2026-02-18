<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

new class extends Component {
    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user = Auth::user();
        $user->name = $this->name;
        $user->email = $this->email;

        if ($this->password) {
            $user->password = Hash::make($this->password);
        }

        $user->save();
        $this->reset(['password', 'password_confirmation']);

        $this->dispatch('alert', message: 'Perfil actualizado correctamente', type: 'success');
    }
};
?>

<div class="w-full max-w-3xl mx-auto">
    <div
        class="bg-white rounded-xl shadow-xl shadow-emerald-100 border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">

        <div class="mb-6 border-b border-gray-100 pb-4">
            <span class="text-emerald-700 text-2xl font-bold">Mi Perfil de Acceso</span>
            <p class="text-sm text-gray-500 mt-1">Actualiza tus credenciales de administrador y seguridad.</p>
        </div>



        <form wire:submit.prevent="updateProfile" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Nombre de Usuario" wire:model="name" class="emerald"
                        placeholder="Tu nombre..." />
                    @error('name')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-lable-text label="Correo Electrónico" type="email" wire:model="email" class="emerald"
                        placeholder="admin@zoocare.com" />
                    @error('email')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <x-lable-text label="Nueva Contraseña" type="password" wire:model="password" class="emerald"
                        placeholder="••••••••" />
                </div>

                <div>
                    <x-lable-text label="Confirmar Contraseña" type="password" wire:model="password_confirmation"
                        class="emerald" placeholder="••••••••" />
                </div>
                @error('password')
                    <div class="col-span-1 md:col-span-2 text-red-500 text-xs">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-span-1 md:col-span-2 mt-2">
                <x-mensaje-instruc color="emerald" mensaje="La contraseña debe tener al menos 8 caracteres." />
            </div>

            <div
                class="flex flex-col-reverse md:flex-row items-center justify-end gap-3 pt-4 border-t border-gray-100 mt-6">
                <span wire:loading class="text-xs text-emerald-500 font-bold animate-pulse">Guardando...</span>

                <x-btn-simple type="emerald">
                    Actualizar Datos
                </x-btn-simple>
            </div>
        </form>
    </div>
</div>
