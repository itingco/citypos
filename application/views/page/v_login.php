<div class="body-login animated fadeIn">
    <span class="icon-login"><i class="fas fa-user-alt"></i></span>

    <div class="form-login">
        <form method="POST" id="login">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="row">
                <div class="input-field col s12">
                    <i class="fas fa-user prefix"></i>
                    <input id="Username" type="text" class="validate" name="Username">
                    <label for="Username">Username</label>
                </div>
            </div>
            <div class="row">
                <div class="input-field col s12">
                    <i class="fas fa-lock prefix"></i>
                    <input id="Password" type="Password" class="validate" name="Password">
                    <label for="Password">Password</label>
                </div>
            </div>
            <div class="row ">
                <button class="btn col s8 offset-s2" type="submit">Login</button>
            </div>
        </form>
    </div>

    <div class="forgot">
        <a href="#" class="btn-Lupa">Lupa Password</a>
    </div>
</div>

<div class="flash-msg">
    <?= $this->session->flashdata('message'); ?>
</div>