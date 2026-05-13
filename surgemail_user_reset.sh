#!/bin/bash

userid=$1
SSH="/usr/bin/ssh -oConnectTimeout=10"
DONDE=`hostname`
ejecutado=`$SSH root@10.0.249.249 2>&1 tellmail delete_user $userid | tail -n1`
resultado=`echo $ejecutado | cut -d" " -f7`
resultado1=`echo $ejecutado | cut -d" " -f1`
if [ $resultado1 == "Failed" ] && [ $resultado == "does" ] 
then
texto="El usuario no existe"
elif [ $resultado1 == "User" ] && [ $resultado == "deleted" ]
then
texto="El usuario ha sido reseteado"
else
texto=$ejecutado
fi

echo "Se ejecuta desde $DONDE"
echo " "
echo "###### 1 - Reseteo de usuario $userid  #####"
echo " "
echo "###### 2 - Reseteo con resultado #####"
echo " "
echo " **********"
echo " "
echo $texto
#$SSH root@10.0.249.241 2>&1 tellmail delete_user $userid | tail -n2 
echo " "
echo " **********"
