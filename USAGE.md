# Usage Guide - PHP SPA Docker Executor

This guide provides detailed instructions for using, deploying, and managing the PHP SPA Docker Executor project.

## Table of Contents

1. [Local Development](#local-development)
2. [Docker Usage](#docker-usage)
3. [GitLab CI/CD Setup](#gitlab-cicd-setup)
4. [AWS EKS Deployment](#aws-eks-deployment)
5. [Monitoring and Troubleshooting](#monitoring-and-troubleshooting)

---

## Local Development

### Prerequisites

Ensure you have the following installed:

```bash
# Check PHP version (requires 8.1+)
php -v

# Check Composer
composer --version

# Check Docker
docker --version
```

### Installation

```bash
# Clone the repository
git clone <your-repo-url>
cd Project_PhpSpaDockerExecutor

# Install dependencies
composer install
```

### Running Locally

#### Option 1: PHP Built-in Server

```bash
# Start server on localhost only
php -S localhost:8000 -t public

# Start server accessible from network
php -S 0.0.0.0:8000 -t public
```

#### Option 2: Using Composer Script

```bash
# Local access only
composer serve

# Network access
composer serve:public
```

### Running Tests

```bash
# Run all tests
composer test

# Run with verbose output
./vendor/bin/phpunit tests/ --testdox

# Run with coverage report
composer test:coverage

# Run specific test file
./vendor/bin/phpunit tests/CalculatorTest.php

# Run specific test method
./vendor/bin/phpunit tests/CalculatorTest.php --filter testAddPositiveNumbers
```

### Linting

```bash
# Check PHP syntax
composer lint

# Manual syntax check
php -l public/index.php
php -l src/Calculator.php
```

---

## Docker Usage

### Building the Image

```bash
# Build with default tag
docker build -t php-spa-app:latest .

# Build with specific tag
docker build -t php-spa-app:v1.0.0 .

# Build with no cache
docker build --no-cache -t php-spa-app:latest .
```

### Running the Container

```bash
# Basic run
docker run -p 8000:8000 php-spa-app:latest

# Run in background (detached)
docker run -d -p 8000:8000 --name php-app php-spa-app:latest

# Run with environment variables
docker run -d -p 8000:8000 \
  -e APP_ENV=production \
  --name php-app \
  php-spa-app:latest

# Run with volume mount (for development)
docker run -d -p 8000:8000 \
  -v $(pwd)/public:/app/public \
  --name php-app \
  php-spa-app:latest
```

### Container Management

```bash
# View running containers
docker ps

# View container logs
docker logs php-app

# Follow logs in real-time
docker logs -f php-app

# Execute command in container
docker exec -it php-app /bin/bash

# Stop container
docker stop php-app

# Start stopped container
docker start php-app

# Remove container
docker rm php-app

# Remove container and image
docker rm php-app
docker rmi php-spa-app:latest
```

### Pushing to Registry

```bash
# Login to GitLab Container Registry
docker login registry.gitlab.com

# Tag for registry
docker tag php-spa-app:latest registry.gitlab.com/your-group/php-spa-project:latest

# Push to registry
docker push registry.gitlab.com/your-group/php-spa-project:latest
```

---

## GitLab CI/CD Setup

### 1. Create GitLab Project

1. Go to GitLab and create a new project
2. Clone the repository locally
3. Push your code to GitLab

```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://gitlab.com/your-group/php-spa-project.git
git push -u origin main
```

### 2. Set Up GitLab Runner

#### Install Runner on EC2

```bash
# Download GitLab Runner
sudo curl -L --output /usr/local/bin/gitlab-runner \
  https://gitlab-runner-downloads.s3.amazonaws.com/latest/binaries/gitlab-runner-linux-amd64

# Make executable
sudo chmod +x /usr/local/bin/gitlab-runner

# Create user
sudo useradd --comment 'GitLab Runner' --create-home gitlab-runner --shell /bin/bash

# Install service
sudo gitlab-runner install --user=gitlab-runner --working-directory=/home/gitlab-runner
sudo gitlab-runner start
```

#### Register Runner with Docker Executor

```bash
sudo gitlab-runner register \
  --url https://gitlab.com/ \
  --registration-token YOUR_PROJECT_TOKEN \
  --executor docker \
  --docker-image php:8.1 \
  --description "docker-runner" \
  --tag-list "ec2,php" \
  --run-untagged="false" \
  --locked="false"
```

#### Install Docker on Runner

```bash
# Install Docker
sudo yum install docker -y

# Start and enable Docker
sudo systemctl start docker
sudo systemctl enable docker

# Allow GitLab Runner to use Docker
sudo usermod -aG docker gitlab-runner
sudo chmod 666 /var/run/docker.sock
```

### 3. Configure CI/CD Variables

Go to **Settings > CI/CD > Variables** and add:

| Variable | Value | Protected | Masked |
|----------|-------|-----------|--------|
| `AWS_ACCESS_KEY_ID` | Your AWS access key | Yes | Yes |
| `AWS_SECRET_ACCESS_KEY` | Your AWS secret key | Yes | Yes |
| `AWS_DEFAULT_REGION` | us-east-1 | No | No |

### 4. Unprotect Branch (if needed)

Go to **Settings > Repository > Protected Branches** and unprotect `main` to allow force pushes during development.

---

## AWS EKS Deployment

### 1. Create EKS Cluster

```bash
# Using eksctl
eksctl create cluster \
  --name php-cluster \
  --region us-east-1 \
  --nodegroup-name standard-workers \
  --node-type t3.medium \
  --nodes 2 \
  --nodes-min 1 \
  --nodes-max 4
```

Or via AWS Console:
1. Go to EKS service
2. Click "Add cluster" > "Create"
3. Configure cluster settings
4. Add node group

### 2. Configure kubectl

```bash
# Update kubeconfig
aws eks update-kubeconfig \
  --region us-east-1 \
  --name php-cluster

# Verify connection
kubectl get nodes
```

### 3. Deploy Application

```bash
# Apply Kubernetes manifests
kubectl apply -f k8s/application.yaml

# Check deployment status
kubectl get deployments
kubectl get pods
kubectl get svc

# Watch pod status
kubectl get pods -w

# Check pod logs
kubectl logs -l app=php-spa-app
```

### 4. Access Application

```bash
# Get Load Balancer URL
kubectl get svc php-spa-service

# The EXTERNAL-IP column shows the Load Balancer DNS
# Example: a1b2c3d4e5f6g7h8.us-east-1.elb.amazonaws.com
```

### 5. Scaling

```bash
# Manual scaling
kubectl scale deployment php-spa-deployment --replicas=5

# Check HPA status
kubectl get hpa

# View autoscaling events
kubectl describe hpa php-spa-hpa
```

---

## Monitoring and Troubleshooting

### Pipeline Monitoring

```bash
# Check pipeline status in GitLab
# Go to CI/CD > Pipelines

# View job logs
# Click on any job to see detailed logs
```

### Container Troubleshooting

```bash
# Check container health
docker inspect php-app | grep Health

# View container resource usage
docker stats php-app

# Check container processes
docker top php-app
```

### Kubernetes Troubleshooting

```bash
# Check pod status
kubectl describe pod <pod-name>

# View pod logs
kubectl logs <pod-name>

# Stream logs
kubectl logs -f <pod-name>

# Check events
kubectl get events --sort-by=.metadata.creationTimestamp

# Debug with shell
kubectl exec -it <pod-name> -- /bin/bash

# Check service endpoints
kubectl get endpoints php-spa-service
```

### Load Balancer Issues

```bash
# Check Load Balancer status
aws elb describe-load-balancers --region us-east-1

# Check target health
aws elbv2 describe-target-health \
  --target-group-arn <target-group-arn>
```

### Common Issues

#### Runner Not Picking Up Jobs
- Verify runner is online in GitLab
- Check runner tags match job tags
- Restart runner: `sudo gitlab-runner restart`

#### Docker Build Fails
- Check Dockerfile syntax
- Verify base image exists
- Ensure sufficient disk space

#### EKS Deployment Fails
- Verify AWS credentials
- Check kubectl configuration
- Ensure cluster is active
- Verify image pull secrets

#### Load Balancer Not Working
- Wait for instance registration (can take 2-5 minutes)
- Check security group rules
- Verify health check endpoint responds

---

## Cleanup

### Remove Kubernetes Resources

```bash
kubectl delete -f k8s/application.yaml
```

### Remove EKS Cluster

```bash
eksctl delete cluster --name php-cluster --region us-east-1
```

### Remove Docker Resources

```bash
docker stop php-app
docker rm php-app
docker rmi php-spa-app:latest
docker system prune -a
```

### Remove GitLab Runner

```bash
sudo gitlab-runner unregister --all-runners
sudo gitlab-runner stop
sudo systemctl disable gitlab-runner
```
