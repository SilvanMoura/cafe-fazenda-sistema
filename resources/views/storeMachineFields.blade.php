{{-- Campos do cadastro/edição de máquina da loja. $prefixo: "c" (cadastro) ou "e" (edição) --}}
<div class="control-group">
    <label for="{{ $prefixo }}_nome" class="control-label">Nome/Modelo<span class="required">*</span></label>
    <div class="controls">
        <input id="{{ $prefixo }}_nome" type="text" name="nome" maxlength="150" value="" />
    </div>
</div>

<div class="control-group">
    <label for="{{ $prefixo }}_numero_serie" class="control-label">Nº Série<span class="required">*</span></label>
    <div class="controls">
        <input id="{{ $prefixo }}_numero_serie" type="text" name="numero_serie" maxlength="100" value="" />
    </div>
</div>

<div class="control-group">
    <label for="{{ $prefixo }}_fabricante_id" class="control-label">Fabricante</label>
    <div class="controls">
        <select id="{{ $prefixo }}_fabricante_id" name="fabricante_id">
            <option></option>
            @foreach($manufactures as $f)
            <option value="{{ $f->id }}">{{ $f->nome }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="control-group">
    <label for="{{ $prefixo }}_observacoes" class="control-label">Observações</label>
    <div class="controls">
        <textarea id="{{ $prefixo }}_observacoes" name="observacoes" rows="3"></textarea>
    </div>
</div>
