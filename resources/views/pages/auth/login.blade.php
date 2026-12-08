@extends('layouts.auth_app')

@section('title')
    Iniciar Sesión
@endsection

@section('content')
    <div class="card shadow-sm border-0" style="border-top: 4px solid #0b5fa5 !important;">
        <div class="card-header bg-white pt-4 pb-0 border-0 text-center">
            <h4 class="font-weight-bold text-dark m-0" style="color: #0b5fa5 !important;">Inicia sesion</h4>
        </div>

        <div class="card-body pt-2">
            <form method="POST" action="{{ route('login') }}" id="login">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small rounded">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group mb-3">
                    <label for="email" class="text-dark font-weight-600">Correo Electrónico</label>
                    <input aria-describedby="emailHelpBlock" id="email" type="email"
                           class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email"
                           placeholder="ejemplo@crediacel.com" tabindex="1"
                           value="{{ (Cookie::get('email') !== null) ? Cookie::get('email') : old('email') }}" autofocus
                           required>
                    <div class="invalid-feedback">
                        {{ $errors->first('email') }}
                    </div>
                </div>

                <div class="form-group mb-4">
                    <div class="d-block flex-row justify-content-between">
                        <label for="password" class="control-label text-dark font-weight-600">Contraseña</label>
                    </div>
                    <input aria-describedby="passwordHelpBlock" id="password" type="password"
                           value="{{ (Cookie::get('password') !== null) ? Cookie::get('password') : null }}"
                           placeholder="Ingresa tu contraseña"
                           class="form-control{{ $errors->has('password') ? ' is-invalid': '' }}" name="password"
                           tabindex="2" required>
                    <div class="invalid-feedback">
                        {{ $errors->first('password') }}
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn text-white btn-lg btn-block font-weight-bold shadow-sm" tabindex="4" 
                            style="background-color: #0b5fa5; border: none; transition: background 0.2s;" 
                            id="boton_login"
                            onmouseover="this.style.backgroundColor='#084b82'" 
                            onmouseout="this.style.backgroundColor='#0b5fa5'">
                        Ingresar al Sistema
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="login_div" style="display: none;">
        <div class="loader"></div>
    </div>
@endsection