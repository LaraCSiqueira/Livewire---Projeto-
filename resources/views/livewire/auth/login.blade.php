<div style="background-color: rgb(211, 186, 251); min-height: 100vh;" class="d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="card shadow-lg border-0 p-4 bg-white rounded-4" style="max-width: 400px;">
                <div class="card-body d-flex flex-column align-items-center">
                    
                    <i class="bi bi-person-check-fill" style="font-size: 5rem; color: rgb(207, 177, 255)"></i>
                    <h2 class="text-center mb-4" style="color: #444;"><strong>LOGIN</strong></h2>

                    @if (session()->has('Error'))
                        <div class="alert alert-danger">{{ session('Error') }}</div>
                    @endif



                    <form class="w-100" wire:submit.prevent='login' >
                        <div class="mb-3">
                            <label for="inputState" class="form-label">Identificação</label>
                            <select id="inputState" class="form-select">
                                <option selected>Secretaria</option>
                                <option>Aluno</option>
                                <option>Professor</option>
                                <option>Coordenador</option>
                                <option>Diretor</option>
                                <option>Responsável</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="inputEmail4" class="form-label">Email</label>
                            <input type="email" class="form-control" id="inputEmail4" wire:model='email' placeholder="seu@email.com">
                        </div>

                        <div class="mb-3">
                            <label for="inputPassword4" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="inputPassword4" wire:model='password' placeholder="******">
                        </div>

                        <div class="text-center mb-4">
                            <a href="#" class="text-decoration-none small">Esqueceu a Senha?</a>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg shadow-sm">Entrar</button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
