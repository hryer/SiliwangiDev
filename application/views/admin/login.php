
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin</title>
    <!-- Bootstrap core CSS -->
    <link href="<?php echo base_url(); ?>css/bootstrap.css" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="<?php echo base_url(); ?>css/admin-style.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="css/signin.css"> -->
    <style>
      .hide{
    color:#FF0000;
  }

  </style>
  </head>

  <body id="signin">
    
    <div class="container">

      <form class="form-signin" action="<?php echo base_url();?>adminLogin/loginSubmit" method="post">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        <h2 class="form-signin-heading text-center">CMS SiliwangiDev</h2>
        <label for="inputEmail" class="sr-only" >Email address</label>
        <input type="text" id="inputEmail" class="form-control" placeholder="id" required autofocus name="username">
        <label for="inputPassword" class="sr-only">Password</label>
        <input type="password" id="inputPassword" class="form-control" placeholder="Password" required name="pass">
        <div class="checkbox">
          <label>
            <input type="checkbox" value="remember-me"> Remember me
          </label>
        </div>
        <button class="btn btn-lg btn-primary btn-block" type="submit">Sign in</button>
        <div class="panel panel-info" style="margin-top:15px;">
          <div class="panel-heading"><strong>Demo</strong> &mdash; try the CMS with the demo account</div>
          <div class="panel-body">
            <p style="margin-bottom:8px;">Username: <code>demo</code><br>Password: <code>demo1234</code></p>
            <button type="button" class="btn btn-info btn-sm btn-block" id="demo-fill">Fill demo login</button>
          </div>
        </div>
        <a class="button hide"><?php echo validation_errors(); ?>
          <?php if(isset($loginerror)){ ?> <?php echo html_escape($loginerror); ?> <?php } ?></a>
      </form>

    </div> <!-- /container -->

    <section>

    </section>

    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>js/bootstrap.js"></script>
    <script>
      document.getElementById('demo-fill').addEventListener('click', function(){
        document.getElementById('inputEmail').value = 'demo';
        document.getElementById('inputPassword').value = 'demo1234';
      });
    </script>
  </body>
</html>
