{{/*
Building blocks for the network rules in networkpolicy.yaml.
*/}}
{{- define "chart.network.dns" -}}
- toEndpoints:
    - matchLabels:
        k8s:io.kubernetes.pod.namespace: kube-system
        k8s-app: kube-dns
  toPorts:
    - ports: [{port: "53", protocol: UDP}, {port: "53", protocol: TCP}]
{{- end }}

{{- define "chart.network.database" -}}
- toEndpoints:
    - matchLabels:
        k8s:io.kubernetes.pod.namespace: postgresql
        cnpg.io/cluster: database
  toPorts:
    - ports: [{port: "5432", protocol: TCP}]
{{- end }}

{{/* Every pod that runs MetaGer's code: app, worker, queue, scheduler, reverb */}}
{{- define "chart.network.metager" -}}
matchLabels:
  app: {{ .Release.Name }}
matchExpressions:
  - {key: app.kubernetes.io/component, operator: NotIn, values: [backup]}
{{- end }}

{{- define "chart.network.valkey" -}}
matchLabels:
  app.kubernetes.io/name: valkey
  app.kubernetes.io/instance: {{ .Release.Name }}
{{- end }}
