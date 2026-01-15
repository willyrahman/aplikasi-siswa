<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-center">
                    <h4>Login Aplikasi</h4>
                </div>
                <div class="card-body">
                    <?php Flasher::flash(); ?>
                    <form action="<?= BASEURL; ?>/login/process" method="post">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="login" class="btn btn-primary">Login</button>
                        </div>
                        <div class="mt-3 text-center">
                            <span class="small">Belum punya akun? <a href="<?= BASEURL; ?>/login/register">Daftar disini</a></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
