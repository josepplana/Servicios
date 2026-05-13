<div style="background-color:#6E6E6E;color:#FFFFFF;width:91%;-moz-border-radius: 15px 15px 15px 15px;border-radius: 15px 15px 15px 15px;">
                <H4 align="center">Sonda reseteo de usuario SURGEMAIL</H4>
</div>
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
                if(isset($_POST["vparam"])){
                                                $userid = $_POST["vparam"];
                                }
		$n = rand(0,100000);
                $TMP_FILE="/var/tmp/surgemail_reset_user_".$n.".txt";
                $a="../sh/surgemail_user_reset.sh $userid";
	 	$fecha=date("d-m-Y H:i:s");
                @session_start();
                $usuario=$_SESSION["usuarioactual"];
                $logueado="Sonda reseteo de usuario SURGEMAIL".";".$fecha.";".$usuario.";IDUSER:".$userid;
                $fp = fopen("/datos/aplicaciones/monitor_dno/log/USER_SURGEMAIL","a");
                fwrite($fp, $logueado . PHP_EOL);
                fclose($fp);

                exec("sh $a > $TMP_FILE");
                $archivo = file_get_contents("$TMP_FILE");
                $archivo = ucfirst($archivo);
                $archivo = nl2br($archivo);
                echo $archivo;
                unlink($TMP_FILE);
        ?>
