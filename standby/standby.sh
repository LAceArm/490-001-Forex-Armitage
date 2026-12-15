#!/bin/bash
# Watches backend-prod's RabbitMQ (port 5672) every 3 seconds.
# 3 failed checks in a row start the failover.
# After a failover, 3 successful checks in a row start the failback.
fails=0    # consecutive failed checks
oks=0      # consecutive successful checks
down=false # true while backend-standby is the primary

while true; do
    ## Check backend-prod's RabbitMQ
    if timeout 2 bash -c '</dev/tcp/100.65.5.98/5672'; then
        oks=$((oks + 1))
        fails=0
    else
        fails=$((fails + 1))
        oks=0
    fi

    ## FAILOVER: backend-prod is down
    if [ $fails -ge 3 ] && [ $down = false ]; then
        # Stop replication; backend-standby becomes primary database
        mysql -e "STOP REPLICA;"
        
        # Point frontend-prod at backend-standby and restart its log listener
        ssh frontend@100.70.243.41 "sed -i 's/100.65.5.98/100.75.92.77/' \
        ~/490-001-Forex-Armitage/frontend/config/frontend_mq.ini \
        ~/490-001-Forex-Armitage/frontend/config/frontend_logging_mq.ini && sudo systemctl restart frontend-log-listener"

        # Point dmz-prod at backend-standby and restart its listener
        ssh st992dmz@100.66.245.61 "sed -i 's/100.65.5.98/100.75.92.77/' \
        ~/490-001-Forex-Armitage/dmz/config/dmz_mq.ini \
        ~/490-001-Forex-Armitage/dmz/config/dmz_logging_mq.ini && sudo systemctl restart listener dmz-log-listener"

        # Start listeners and timer on backend-standby
        systemctl start backend_listener email_listener log_listener update-rates.timer

        # backend-standby is now the primary
        down=true
    fi

    ## FAILBACK: backend-prod is back up
    if [ $oks -ge 3 ] && [ $down = true ]; then
        # Replace backend-prod's database with backend-standby's
        mysqldump fxtrader | ssh jdk39@100.65.5.98 "sudo mysql fxtrader"
        
        # Stop listeners and timer on backend-standby
        systemctl stop backend_listener email_listener log_listener update-rates.timer

        # Point frontend-prod back at backend-prod and restart its log listener
        ssh frontend@100.70.243.41 "sed -i 's/100.75.92.77/100.65.5.98/' \
        ~/490-001-Forex-Armitage/frontend/config/frontend_mq.ini \
        ~/490-001-Forex-Armitage/frontend/config/frontend_logging_mq.ini && sudo systemctl restart frontend-log-listener"

        # Point dmz-prod back at backend-prod and restart its listener
        ssh st992dmz@100.66.245.61 "sed -i 's/100.75.92.77/100.65.5.98/' \
        ~/490-001-Forex-Armitage/dmz/config/dmz_mq.ini \
        ~/490-001-Forex-Armitage/dmz/config/dmz_logging_mq.ini && sudo systemctl restart listener dmz-log-listener"
        
        # Start replication from backend-prod
        mysql -e "START REPLICA;"
        
        # Backend-prod is the primary again
        down=false
    fi

    sleep 3
done 