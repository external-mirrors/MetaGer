#!/bin/bash
# chart/templates/networkpolicy.yaml: this very job must not get past the gateway.
# A name that does not resolve would look like a closed port.
set -euo pipefail

# The same shortening as in update_deployment.sh
HELM_RELEASE_NAME=$(echo ${HELM_RELEASE_NAME:0:53} | sed 's/-$//')
VALKEY_RELEASE_NAME="$(echo ${HELM_RELEASE_NAME:0:41} | sed 's/-$//')-valkey"

for target in \
    $HELM_RELEASE_NAME:80 $HELM_RELEASE_NAME-reverb:8081 \
    $VALKEY_RELEASE_NAME:6379 $VALKEY_RELEASE_NAME-master:6379 $VALKEY_RELEASE_NAME-sentinel:26379; do
    host=${target%:*}.$KUBE_NAMESPACE.svc.cluster.local
    getent hosts "$host" >/dev/null || { echo "ERROR: cannot resolve $host"; exit 1; }
    ! nc -z -w 5 "$host" "${target#*:}" || { echo "ERROR: any pod can reach $target"; exit 1; }
done
echo "only the gateway gets to $HELM_RELEASE_NAME"
