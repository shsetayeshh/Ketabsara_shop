
<?php 
if(count($Errors)>=1){
    foreach($Errors as $error){ ?>
        <div class="alert alert-danger" style="text-align:left;" role="alert">
             <?php echo $error; ?>
        </div>
 <?php } }