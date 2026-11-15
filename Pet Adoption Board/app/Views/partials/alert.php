<?php
// Shows one-off messages. A controller passes them in the view data, e.g.
//   $this->view('myposts/index', ['success' => 'Post updated.']);
//   $this->view('home/index',    ['error'   => 'Something went wrong.']);
?>
<?php if (!empty($success) && is_string($success)): ?>
  <div class="alert alert-success" role="status">
    <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>

<?php if (!empty($error) && is_string($error)): ?>
  <div class="alert alert-error" role="alert">
    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>
