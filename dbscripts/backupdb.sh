TIMESTAMP=$(date +"%Y%m%d-%H%M%S")
mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" -hlocalhost "$MYSQL_DATABASE" > "/home/adityarm/documents/code/cloud/assignments/case5_tugas2/dbscripts/backup-$TIMESTAMP.sql"
