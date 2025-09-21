<?php

class header{
    public function header(){

        ?>
          <h1>Soundtrack -- “Fuel Your Moments with Music”</h1>
<div class="header-right">
  <h3 class="username"><?php echo $_SESSION["username"] ?></h3>
  <a href="http://localhost:8080/mvc_music/admin/?controller=logout" class="logout_link">Logout</a>
</div>
<?php
    }
}


?>