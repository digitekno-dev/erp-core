<?= $this->extend('layout/auth') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-xl-7"><img class="bg-img-cover bg-center" src="<?=base_url()?>/assets/images/login/erp.png" alt="looginpage" width="400"></div>
        <div class="col-xl-5 p-0">
            <div class="login-card">
                <div>
                    <div><a class="logo text-start" href="<?= base_url("/") ?>"><img class="img-fluid for-light" width="200" src="<?=base_url()?>/assets/images/logo/logo-sdi.png" alt="looginpage"><img class="img-fluid for-dark" src="<?=base_url()?>/assets/images/logo/logo_dark.png" alt="looginpage"></a></div>
                    <div class="login-main">
                        <form class="theme-form" method="post" action="<?=base_url()?>auth/login">
                            <h4>Sign in to account</h4>
                            <p>Enter your username & password to login</p>
                            <div class="form-group">
                                <label class="col-form-label">Username</label>
                                <input class="form-control" type="text" name="username" required="" placeholder="Please insert username">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Password</label>
                                <div class="form-input position-relative">
                                    <input class="form-control" type="password" name="password" required="" placeholder="*********">
                                    <div class="show-hide"><span class="show"> </span></div>
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <div class="checkbox p-0">
                                    <input id="checkbox1" type="checkbox">
                                    <label class="text-muted" for="checkbox1">Remember password</label>
                                </div>
                                <button class="btn btn-primary btn-block w-100" type="submit">Sign in</button>
                            </div>
                            <p class="mt-4 mb-0 text-center">Don't have account?<a class="ms-2" href="sign-up.php">Create Account</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>

    <?= $this->endSection() ?>