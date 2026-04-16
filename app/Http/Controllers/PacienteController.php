<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pacientes = Paciente::paginate(2);
        return view('pacientes.index', [
            'title' => 'Pacientes dashboard',
            'pacientes' => $pacientes
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('pacientes.create', [
            'title' => 'Criar Paciente'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|min:2|max:255',
            'email' => 'required|string|email|min:5|max:255|unique:pacientes',
            'telefone' => 'nullable|string|min:10|max:15',
        ],
        [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.string' => 'O campo nome deve ser uma string.',
            'nome.min' => 'O campo nome deve conter no mínimo 2 caracteres.',
            'nome.max' => 'O campo nome deve conter no máximo 255 caracteres.',
            'email.required' => 'O campo email é obrigatório.',
            'email.string' => 'O campo email deve ser uma string.',
            'email.email' => 'O campo email deve ser um endereço de email válido.',
            'email.min' => 'O campo email deve conter no mínimo 5 caracteres.',
            'email.max' => 'O campo email deve conter no máximo 255 caracteres.',
            'email.unique' => 'O email fornecido já está em uso.',
            'telefone.string' => 'O campo telefone deve ser uma string.',
            'telefone.min' => 'O campo telefone deve conter no mínimo 10 caracteres.',
            'telefone.max' => 'O campo telefone deve conter no máximo 15 caracteres.',
        ]);

        Paciente::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'telefone' => $request->telefone,
        ]);

         return to_route('pacientes.index')->with('success', 'Paciente criado com sucesso!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Paciente $paciente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $paciente = Paciente::findOrFail($id);
        return view('pacientes.edit', [
            'title' => 'Editar Paciente',
            'paciente' => $paciente
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|string|min:2|max:255',
            'email' => 'required|string|email|min:5|max:255|unique:pacientes,email,' . $id,
            'telefone' => 'nullable|string|min:10|max:15',
        ],
        [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.string' => 'O campo nome deve ser uma string.',
            'nome.min' => 'O campo nome deve conter no mínimo 2 caracteres.',
            'nome.max' => 'O campo nome deve conter no máximo 255 caracteres.',
            'email.required' => 'O campo email é obrigatório.',
            'email.string' => 'O campo email deve ser uma string.',
            'email.email' => 'O campo email deve ser um endereço de email válido.',
            'email.min' => 'O campo email deve conter no mínimo 5 caracteres.',
            'email.max' => 'O campo email deve conter no máximo 255 caracteres.',
            'email.unique' => 'O email fornecido já está em uso por outro paciente.',
            'telefone.string' => 'O campo telefone deve ser uma string.',
            'telefone.min' => 'O campo telefone deve conter no mínimo 10 caracteres.',
            'telefone.max' => 'O campo telefone deve conter no máximo 15 caracteres.',
        ]);

        $paciente = Paciente::findOrFail($id);
        $paciente->update([
            'nome' => $request->nome,
            'email' => $request->email,
            'telefone' => $request->telefone,
        ]);

         return to_route('pacientes.index')->with('success', 'Paciente atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $paciente = Paciente::findOrFail($id);
    
        $paciente->delete();
        return to_route('pacientes.index')->with('success', 'Paciente deletado com sucesso!');
    }
}
