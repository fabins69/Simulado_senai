<div>
   <div class="container-fluid py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Novo Produto</h2>
        <p class="text-muted mb-0">Cadastre um novo produto.</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form wire:submit.prevent="store">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nome</label>
                        <input type="text" class="form-control @error('nome') is-invalid @enderror" wire:model="nome">
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tamanho</label>
                        <input type="text" class="form-control @error('tamanho') is-invalid @enderror" wire:model="tamanho">
                        @error('tamanho') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Materiais</label>
                        <textarea class="form-control @error('materiais') is-invalid @enderror" rows="3" wire:model="materiais"></textarea>
                        @error('materiais') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Valor</label>
                        <input type="number" step="0.01" class="form-control @error('valor') is-invalid @enderror" wire:model="valor">
                        @error('valor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Peso</label>
                        <input type="number" class="form-control @error('peso') is-invalid @enderror" wire:model="peso">
                        @error('peso') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Estoque mínimo</label>
                        <input type="number" class="form-control @error('estoque_min') is-invalid @enderror" wire:model="estoque_min">
                        @error('estoque_min') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="{{ route('login') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
