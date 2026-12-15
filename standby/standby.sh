#!/bin/bash
# Used to verify connectivity--if fails reaches 3, that means that RabbitMQ on backend-prod has been down long enough
# to justify activating our failover. If oks reaches 3, that means that RabbitMQ on backend-prod is back up, and 
# we can activate our failback
fails=0
oks=0
down=false
while true; do
    ## Check backend-prod's RabbitMQ status
    if timeout 2 bash -c '</dev/tcp/100.65.5.98/5672'; then
        [ $oks -lt 3 ] && oks=$((oks + 1))
        fails=0
    else
        [ $fails -lt 3 ] && fails=$((fails + 1))
        oks=0
    fi

    ## FAILOVER: backend-prod is down
    if [ $fails -ge 3 ] && [ $down = false ]; then
        # Disable database replication
        mysql -e "STOP REPLICA;"

        # Start listeners and timer
        systemctl start backend_listener email_listener log_listener update-rates.timer
        
        # Boolean states whether backend-prod is down; i.e., down = true
        down=true

        ## Reconfigure .ini files on dmz-prod and frontend-prod, pointing to backend-standby while backend-prod is down
        # frontend-prod
        ssh frontend@100.70.243.41 "sed -i 's/100.65.5.98/100.75.92.77/' \
        ~/490-001-Forex-Armitage/frontend/config/frontend_mq.ini \
        ~/490-001-Forex-Armitage/frontend/config/frontend_logging_mq.ini && sudo systemctl restart frontend-log-listener"
        # dmz-prod
        ssh st992dmz@100.66.245.61 "sed -i 's/100.65.5.98/100.75.92.77/' \
        ~/490-001-Forex-Armitage/dmz/config/dmz_mq.ini \
        ~/490-001-Forex-Armitage/dmz/config/dmz_logging_mq.ini && sudo systemctl restart listener dmz-log-listener"
    fi

    ## FAILBACK: backend-prod is back up
    if [ $oks -ge 3 ] && [ $down = true ] timeout 2 bash -c '</dev/tcp/100.65.5.98/3306'; then
        # Stop listeners and timer
        systemctl stop backend_listener email_listener log_listener update-rates.timer

        # Dump and replace backend-standby's database on backend-prod
        (echo "SET sql_log_bin=0;"; mysqldump fxtrader) | ssh jdk39@100.65.5.98 "sudo mysql fxtrader"

        # Reconfigure .ini files on dmz-prod and frontend-prod, pointing to backend-prod once back up
        # frontend-prod
        ssh frontend@100.70.243.41 "sed -i 's/100.75.92.77/100.65.5.98/' \
        ~/490-001-Forex-Armitage/frontend/config/frontend_mq.ini \
        ~/490-001-Forex-Armitage/frontend/config/frontend_logging_mq.ini && sudo systemctl restart frontend-log-listener"
        # dmz-prod
        ssh st992dmz@100.66.245.61 "sed -i 's/100.75.92.77/100.65.5.98/' \
        ~/490-001-Forex-Armitage/dmz/config/dmz_mq.ini \
        ~/490-001-Forex-Armitage/dmz/config/dmz_logging_mq.ini && sudo systemctl restart listener dmz-log-listener"
        
        # Enable database replication
        mysql -e "START REPLICA;"
        
        # Boolean states whether backend-prod is down; i.e., down = true
        down=false
    fi
    sleep 3
done 