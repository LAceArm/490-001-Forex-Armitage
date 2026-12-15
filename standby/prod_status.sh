#!/bin/bash

# Check RabbitMQ status
if timeout 2 bash -c '</dev/tcp/100.65.5.98/5672'; then
    echo "prod up"
else
    echo "prod down"
    mysql -e "STOP REPLICA; RESET REPLICA ALL;"
    systemctl start backend_listener email_listener log_listener update-rates.timer
fi

#         