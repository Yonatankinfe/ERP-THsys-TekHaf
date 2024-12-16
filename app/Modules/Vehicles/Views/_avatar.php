<div class="row">
    <div class="col-12 d-flex justify-content-center">
        

        
         <?= isset($user) ? $user->renderAvatar(140) : (new \Bonfire\Users\User())->renderAvatar(140) ?>
        

    </div>
    <div class="col-12 mt-4">
        
         <input type="text" readonly class="form-control-plaintext" id="placeHolder" value="">
        
    </div>
</div>
