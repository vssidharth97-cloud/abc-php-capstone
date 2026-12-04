pipeline {
  agent any
  environment {
    AWS_REGION     = 'us-west-2'
    AWS_ACCOUNT_ID = '699933108684'
    ECR_REPO       = 'abc-php-app'
    ECR_REGISTRY   = "${AWS_ACCOUNT_ID}.dkr.ecr.${AWS_REGION}.amazonaws.com"
    ECR_URI        = "${ECR_REGISTRY}/${ECR_REPO}"
    IMAGE_TAG      = "${BUILD_NUMBER}"
    CLUSTER        = 'abc-cluster'
    DB_CREDS       = credentials('mysql-app-creds')
    ROOT_PW        = credentials('mysql-root-password')
  }
  stages {
    stage('Checkout') {
      steps { checkout scm }
    }
    stage('Build Image') {
      steps { sh 'docker build -t ${ECR_URI}:${IMAGE_TAG} .' }
    }
    stage('ECR Login') {
      steps {
        sh 'aws ecr get-login-password --region ${AWS_REGION} | docker login --username AWS --password-stdin ${ECR_REGISTRY}'
      }
    }
    stage('Push Image') {
      steps { sh 'docker push ${ECR_URI}:${IMAGE_TAG}' }
    }
    stage('Deploy with Helm') {
      steps {
        sh '''
          aws eks update-kubeconfig --name ${CLUSTER} --region ${AWS_REGION}
          helm upgrade --install abc-app ./helm/abc-app \
            --namespace abc --create-namespace \
            --set image.repository=${ECR_URI} \
            --set image.tag=${IMAGE_TAG} \
            --set-string db.user=${DB_CREDS_USR} \
            --set-string db.password=${DB_CREDS_PSW} \
            --set-string db.rootPassword=${ROOT_PW} \
            --wait --timeout 8m
        '''
      }
    }
  }
  post {
    success { echo "Deployed ${ECR_URI}:${IMAGE_TAG}" }
    failure { echo 'Pipeline failed - check the stage logs' }
  }
}
