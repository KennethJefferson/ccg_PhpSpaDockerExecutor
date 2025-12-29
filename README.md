# PHP SPA Docker Executor Project

A PHP Single Page Application with GitLab CI/CD pipeline using self-managed runners with Docker executor. This project demonstrates a complete CI/CD workflow including build, test, Docker containerization, and Kubernetes deployment to AWS EKS.

## Overview

This project showcases:
- **PHP 8.1** single page application with Composer dependency management
- **GitLab CI/CD** pipeline with self-managed Docker executor runner
- **Docker** containerization with multi-stage builds
- **Kubernetes** deployment to AWS EKS with load balancer service
- **SAST** (Static Application Security Testing) integration

## Project Structure

```
Project_PhpSpaDockerExecutor/
├── src/                          # PHP source code
│   └── Calculator.php            # Sample PHP class
├── public/                       # Public web root
│   ├── index.php                 # Main entry point
│   └── images/                   # Static assets
│       └── gitlab-logo.png       # GitLab logo
├── tests/                        # PHPUnit test files
│   └── CalculatorTest.php        # Unit tests
├── k8s/                          # Kubernetes manifests
│   └── application.yaml          # Deployment & Service
├── composer.json                 # PHP dependencies
├── Dockerfile                    # Docker build configuration
├── .gitlab-ci.yml               # GitLab CI/CD pipeline
├── .gitignore                   # Git ignore rules
├── .env.example                 # Environment variables template
├── USAGE.md                     # Detailed usage guide
├── CHANGELOG.md                 # Version history
└── CLAUDE.md                    # AI assistant instructions
```

## Tech Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| PHP | 8.1 | Server-side scripting |
| Composer | Latest | Dependency management |
| PHPUnit | 10.x | Unit testing |
| Docker | 20.x | Containerization |
| Kubernetes | 1.28+ | Container orchestration |
| AWS EKS | Latest | Managed Kubernetes |
| GitLab CI/CD | Latest | CI/CD pipeline |

## Prerequisites

### Local Development
- PHP 8.1 or higher
- Composer 2.x
- Docker 20.x or higher
- Git

### CI/CD Infrastructure
- GitLab account with project
- Self-managed GitLab Runner with Docker executor
- AWS account with EKS cluster
- AWS CLI configured with appropriate IAM credentials

## Quick Start

### 1. Clone and Install Dependencies

```bash
# Clone the repository
git clone <your-gitlab-repo-url>
cd Project_PhpSpaDockerExecutor

# Install PHP dependencies
composer install
```

### 2. Run Locally

```bash
# Start PHP built-in server
php -S localhost:8000 -t public

# Or with universal access
php -S 0.0.0.0:8000 -t public
```

Visit `http://localhost:8000` in your browser.

### 3. Run Tests

```bash
# Run PHPUnit tests
./vendor/bin/phpunit tests/

# Run with coverage
./vendor/bin/phpunit tests/ --coverage-text
```

### 4. Build Docker Image

```bash
# Build the image
docker build -t php-spa-app:latest .

# Run the container
docker run -p 8000:8000 php-spa-app:latest
```

## GitLab CI/CD Pipeline

The pipeline consists of 5 stages:

### Stage 1: Build
- Uses `composer:latest` image
- Runs `composer install` to install dependencies
- Executes on self-managed Docker executor runner

### Stage 2: Lint
- Uses `php:8.1` image
- Runs `php -l` for syntax checking
- Validates PHP code syntax

### Stage 3: Test (SAST)
- Includes GitLab SAST template
- Scans for security vulnerabilities
- Generates security reports

### Stage 4: Package
- Uses Docker-in-Docker (DinD) service
- Builds Docker image
- Pushes to GitLab Container Registry

### Stage 5: Deploy
- Uses AWS CLI image
- Installs kubectl
- Deploys to EKS cluster

## GitLab Runner Setup

### 1. Install GitLab Runner

```bash
# Download GitLab Runner
curl -L --output /usr/local/bin/gitlab-runner \
  https://gitlab-runner-downloads.s3.amazonaws.com/latest/binaries/gitlab-runner-linux-amd64

# Make it executable
chmod +x /usr/local/bin/gitlab-runner

# Create GitLab Runner user
useradd --comment 'GitLab Runner' --create-home gitlab-runner --shell /bin/bash

# Install and start the service
gitlab-runner install --user=gitlab-runner --working-directory=/home/gitlab-runner
gitlab-runner start
```

### 2. Register Runner with Docker Executor

```bash
gitlab-runner register \
  --url https://gitlab.com/ \
  --registration-token YOUR_TOKEN \
  --executor docker \
  --docker-image php:8.1 \
  --description "docker-runner" \
  --tag-list "ec2,php"
```

### 3. Install Docker on Runner

```bash
# Install Docker
sudo yum install docker -y

# Start Docker service
sudo systemctl start docker
sudo systemctl enable docker

# Set permissions
sudo chmod 777 /var/run/docker.sock
```

## AWS EKS Deployment

### 1. Create EKS Cluster

```bash
# Using AWS Console or eksctl
eksctl create cluster \
  --name php-cluster \
  --region us-east-1 \
  --nodegroup-name standard-workers \
  --node-type t3.medium \
  --nodes 2
```

### 2. Configure kubectl

```bash
aws eks update-kubeconfig \
  --region us-east-1 \
  --name php-cluster
```

### 3. Deploy Application

```bash
kubectl apply -f k8s/application.yaml
kubectl get pods
kubectl get svc
```

## CI/CD Variables

Configure these variables in GitLab (Settings > CI/CD > Variables):

| Variable | Description | Protected |
|----------|-------------|-----------|
| `AWS_ACCESS_KEY_ID` | AWS IAM access key | Yes |
| `AWS_SECRET_ACCESS_KEY` | AWS IAM secret key | Yes |
| `AWS_DEFAULT_REGION` | AWS region (e.g., us-east-1) | No |

## Docker Commands Reference

```bash
# Build image
docker build -t php-spa-app:latest .

# Run container
docker run -d -p 8000:8000 --name php-app php-spa-app:latest

# View logs
docker logs php-app

# Stop container
docker stop php-app

# Remove container
docker rm php-app

# Push to registry
docker login registry.gitlab.com
docker tag php-spa-app:latest registry.gitlab.com/your-group/your-project:latest
docker push registry.gitlab.com/your-group/your-project:latest
```

## Kubernetes Commands Reference

```bash
# Apply manifests
kubectl apply -f k8s/application.yaml

# View pods
kubectl get pods

# View services
kubectl get svc

# View logs
kubectl logs -l app=php-spa-app

# Scale deployment
kubectl scale deployment php-spa-deployment --replicas=5

# Delete deployment
kubectl delete -f k8s/application.yaml
```

## Troubleshooting

### Pipeline Fails at Build Stage
- Ensure runner has `ec2` and `php` tags
- Verify Docker is running on the runner
- Check runner is registered and online

### Docker Build Fails
- Verify Dockerfile syntax
- Check base image availability
- Ensure sufficient disk space

### EKS Deployment Fails
- Verify AWS credentials are configured
- Check kubectl is installed correctly
- Ensure EKS cluster is active
- Verify IAM permissions

### Load Balancer Not Working
- Wait for instances to be registered
- Check security group rules
- Verify target health checks

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests
5. Submit a merge request

## License

This project is licensed under the MIT License.

## Author

Generated from GitLab SPA Project course transcripts.
