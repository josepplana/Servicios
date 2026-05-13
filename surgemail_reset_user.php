
<html>

        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"/>
        <meta HTTP-EQUIV="Expires" CONTENT="-1">
        <meta http-equiv="Last-Modified" content="0">
        <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">


<body>


<?php
        header('Content-Type: text/html; charset=iso-8859-1');
        function noCache() {
                                header("Expires: Tue, 01 Jul 2001 06:00:00 GMT");
                                header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
                                header("Cache-Control: no-store, no-cache, must-revalidate");
                                header("Cache-Control: post-check=0, pre-check=0", false);
                                header("Pragma: no-cache");
        }
        nocache();
?>
<div style="background-color:#6E6E6E;color:#FFFFFF;width:84%;-moz-border-radius: 15px 15px 15px 15px;border-radius: 15px 15px 15px 15px;">
		<H4 align="center"> RESETEAR USUARIO EN SURGEMAIL -- Tiempo de ejecucion aprox 30 seg </H4>
</div>
<br>

<style>
#activar ~ .desplegable {display: none;overflow: hidden;}
#activar:checked ~ .desplegable {display: block;}
</style>
<br>
<input id="activar" name="activar" type="checkbox">
<label class="inputlabel" for="activar"><b>Clic para ver indicaciones de uso</b></label>
<div class="desplegable">
<p><b>1.</b> Colocar siempre el usuario completo: <b>usuario@dominio</b></p>
<p><b>2.</b> Existen usuarios cuyo nombre son con caracteres y numeros, solo caracteres o solo <b>numeros</b>
<p>Para estos ultimos probar primero con el usuario numerico completo: <b>918918918</b>@voz.jazztel.com</p>
<p>Y si nos indica que el usuario no existe, probar colocando una <b>"a"</b> al pricipio del usuario: <b>a918918918</b>@voz.jazztel.com</p>
<p><b>3.</b> Al realizar el reseteo nos indicara <b>"El usuario ha sido reseteado"</b></p>
<p>Si se intenta ejecutar nuevamente el reseteo nos indicara "El usuario no existe"</p> 
<p>Esto es normal, por que el proceso elimina el buzon del usuario y se crea nuevamente al ingresar nuevos mensajes</p>
</div>
<br>

<br>

        <b>Usuario a resetear: </b>&nbsp; 
        <input type="text" size="35" name="userid" id="userid">&nbsp; 

<br>

 		<button onclick="sonda_3('../sonda/php/surgemail_user_reset.php',userid.value)" style='width:125px; height:25px'>Ejecutar</button>


</body>
</html>
