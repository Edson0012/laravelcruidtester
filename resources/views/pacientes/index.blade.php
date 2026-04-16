@extends('layouts.auth')

@section('content')
    <div class="container mt-5">
        @if (count($pacientes) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Ativo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pacientes as $paciente)
                        <tr>
                            <td>{{ $paciente->id }}</td>
                            <td>{{ $paciente->nome }}</td>
                            <td>{{ $paciente->email }}</td>
                            <td>{{ $paciente->telefone }}</td>
                            <td>{{ $paciente->ativo ? 'Sim' : 'Não' }}</td>
                            <td>
                                <a class="btn btn-primary" href="{{ route('pacientes.edit', $paciente->id) }}">Editar Paciente</a>
                            </td>
                            <td>
                                <form action="{{ route('pacientes.destroy', $paciente->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja deletar este paciente?')">Deletar Paciente</button>
                                </form>
                            </td>

                        </tr>
                        
                    @endforeach
                </tbody>
            </table>

            <div class="">
                {{ $pacientes->links()}}
            </div>
        @else
            <p class="text-center">Nenhum paciente encontrado.</p>
        @endif
        <a class="btn btn-primary mt-3" href="{{ route('pacientes.create') }}">Criar Paciente</a>
    </div>
@endsection