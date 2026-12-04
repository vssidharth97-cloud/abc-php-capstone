#!/bin/bash
set -e
echo "Password lengths: db=${#DB_CREDS_PSW} root=${#ROOT_PW}"
aws eks update-kubeconfig --name "$CLUSTER" --region "$AWS_REGION"
helm upgrade --install abc-app ./helm/abc-app \
  --namespace abc --create-namespace \
  --set "image.repository=${ECR_URI}" \
  --set "image.tag=${IMAGE_TAG}" \
  --set-string "db.user=${DB_CREDS_USR}" \
  --set-string "db.password=${DB_CREDS_PSW}" \
  --set-string "db.rootPassword=${ROOT_PW}" \
  --wait --timeout 8m
