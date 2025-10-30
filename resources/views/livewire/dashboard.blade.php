<div class="d-flex align-items-center justify-content-center vh-100 " style="background-color:darkorange">
    <div class="card shadow-sm p-5 bg-warning" >

        @if (session()->has('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <h2 class="card-title">Bem vindo</h2>

    </div>
</div>

</div>
