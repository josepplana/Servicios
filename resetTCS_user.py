#!/usr/bin/python3

from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText
from datetime import datetime
from datetime import timedelta
import subprocess as sb
import os
import time
import sys
import random
import string

# Variables:
path = "/graphite1corevoz2/ccvoiceservicios/UTILITIES/PREVENTIVOS/TCS"
SSH = ["ssh", "-q", "-o", "ConnectTimeout=15"]
fecha_actual = datetime.now().strftime("%Y%m%d%H%M")
from_email = "intervenciones@orange.es"
to_email = ["raul.martin@es.logicalis.com", "alejandro.deleon@es.logicalis.com", "david.jimenez@es.logicalis.com"]
#to_email = "raul.martin@es.logicalis.com"
cc_email = "orange.bo.servicios@es.logicalis.com"

# Hosts:
tcs_hosts = [ "10.193.80.88",
              "10.193.80.89",
              "10.193.80.90",
              "10.193.80.91",
              "10.193.83.84",
              "10.193.83.85",
              "10.193.80.66",
              "10.193.80.78" ]

### Generar pass aleatoria
def generar_password(longitud=10):
    caracteres = string.ascii_letters + string.digits + "._"
    return ''.join(random.choices(caracteres, k=longitud))
############################


### Enviar mail con cambio de pass
def sendmail(newpass):
    msg = MIMEMultipart()
    msg["Subject"] = "Cambio de Password de TCS user"
    msg["From"] = from_email
    msg["To"] = ", ".join(to_email)
    #msg["To"] = to_email
    msg["Cc"] = cc_email
    #print(newpass)

    # Contenido del correo en HTML
    html_content = f"""
    <html>
    <body>
        <br>Hola,</br>
        <p>La password ssh del user <b>intervenciones</b> ha cambiado:</p>
        <p>New Password: <b>{newpass}</b></p>
        <p>La nueva password es válida durante <b>24h.</b></p>
        Muchas gracias.
        <br>Un saludo.</br>
    </body>
    </html>
    """
    msg.attach(MIMEText(html_content, "html"))
    
    # Enviar correo utilizando el comando 'sendmail' de Postfix
    try:
        message = msg.as_string()
        process = sb.Popen(
            #["/usr/sbin/sendmail", "-t"],
            ["/usr/sbin/sendmail", "-t", "-f", from_email],
            stdin=sb.PIPE,
            stdout=sb.PIPE,
            stderr=sb.PIPE
        )
        process.communicate(input=message.encode('utf-8'))
        print("Correo enviado exitosamente.")
    except Exception as e:
        print(f"Error al enviar el correo: {e}")
############################


### Chequear cambio de login
def check_last_login():

    lasts_logins = []

    # Chequeo logins:
    for host in tcs_hosts:
        cmd = "last -F intervenciones | head -1 | awk '{print $5, $6, $7, $8}'"
        ssh_cmd = SSH + [host, cmd]
        result = sb.run(ssh_cmd, stdout=sb.PIPE, text=True)
        last_login_str = result.stdout.strip()
        #print(last_login_str)
        try:
            last_login_dt = datetime.strptime(last_login_str, "%b %d %H:%M:%S %Y")
            lasts_logins.append((host, last_login_dt))
        except ValueError:
            print(f"{host} → Fecha inválida: {last_login_str}")
            continue

    if lasts_logins:
        host_mas_reciente, fecha_mas_reciente = max(lasts_logins, key=lambda x: x[1])
        last_login = fecha_mas_reciente.strftime('%Y-%m-%d %H:%M:%S')
        print(f"{last_login}")
    else:
        print("No se encontraron fechas válidas.")

    # Cambio de pass en caso necesario:
    last_change = datetime.strptime(sb.getoutput(f"cat {path}/log/last_change.log"), "%Y-%m-%d %H:%M:%S")
    if fecha_mas_reciente > (last_change + timedelta(hours=24)):
        print("Se cambia pass")
        newpass = generar_password()

        for host in tcs_hosts:
            os.system(f"ssh -q -o ConnectTimeout=15 {host} 'echo \"intervenciones:{newpass}\" | chpasswd'")

        os.system(f"echo '{fecha_mas_reciente}' > {path}/log/last_change.log")
        sendmail(newpass)
    else:
        print("No se cambia pass")
############################


### MAIN ###
def main():
    check_last_login()

if __name__ == "__main__":
    main()
