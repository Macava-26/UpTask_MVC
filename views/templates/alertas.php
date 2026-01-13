<?php
if (isset($alertas) && is_array($alertas)) :
    foreach($alertas as $key => $error):
        foreach($error as $mensaje):
?>
            <div class="alerta <?php echo $key; ?>">
                <?php echo $mensaje; ?>
            </div>
<?php  
        endforeach;
    endforeach;
endif;
?>