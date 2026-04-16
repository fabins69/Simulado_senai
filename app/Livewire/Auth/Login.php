<?php

namespace App\Livewire\Auth;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Login extends Component
{
    public string $nome = '';
    public string $email = '';
    public string $password  = '';
    public string $erro = '';

    protected array $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    protected array $messages = [
        'email.required' => 'O campo e-mail é obrigatório.',
        'email.email'    => 'Informe um e-mail válido.',
        'password.required' => 'O campo senha é obrigatório.',
        'password.min'      => 'A senha deve ter no mínimo 6 caracteres.',
    ];

    public function autenticar(): void
    {
        $this->validate();

        $usuario = Usuario::where('email', $this->email)->first();

        if (! $usuario) {
            $this->erro = 'E-mail não cadastrado no sistema.';
            return;
        }

        if (! Hash::check($this->senha, $usuario->password)) {
            $this->erro = 'Senha incorreta. Tente novamente.';
            return;
        }

        session([
            'usuario_id'   => $usuario->id,
            'usuario_nome' => $usuario->nome,
        ]);

        $this->redirect(route('produtos.create'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.app');
    }
}