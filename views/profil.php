<section class="panel form-panel">
    <div class="panel-title"><div><h2>Mon profil</h2><p>Modifiez votre nom, votre e-mail ou votre mot de passe.</p></div></div>
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="profile_save">
        <input type="hidden" name="return_view" value="profil">
        <label class="field">Nom complet<input name="nom" value="<?= e($user['nom']) ?>" maxlength="100" required></label>
        <label class="field">E-mail<input type="email" name="email" value="<?= e($user['email']) ?>" maxlength="150" required></label>
        <label class="field full">Nouveau mot de passe<input type="password" name="mot_de_passe" minlength="8" autocomplete="new-password">
            <small>Laissez ce champ vide si vous ne souhaitez pas le modifier.</small></label>
        <div class="form-actions"><button class="button primary" type="submit">Enregistrer le profil</button></div>
    </form>
</section>
