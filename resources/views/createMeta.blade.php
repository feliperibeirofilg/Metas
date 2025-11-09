@extends('layout.app')

@section('content')

<div>
    <form action="route{'metas.store'}" method="post">
        @csrf
        <div>
            <label for="metas">
                <input type="text" id='metas' name="metas" placeholder="Digite a sua meta">
            </label>
        </div>

        <div>
            <label for="tipoMeta">
                <input type="option" id="tipoMeta" name="tipoMeta">
                <select name="option" id="tipoMeta">
                    <option value="Grande">Grande</option>
                    <option value="Media">Media</option>
                    <option value="Facil">Facil</option>
                </select>
            </label>
        </div>
        <div>
            <input type="button" value="Salvar">
        </div>
    </form>
</div>

@endsection