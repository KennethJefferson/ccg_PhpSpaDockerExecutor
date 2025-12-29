# CLAUDE.md - AI Assistant Instructions

This file provides context and instructions for AI assistants (like Claude) working on this project.

## Project Overview

**Name:** PHP SPA Docker Executor
**Type:** PHP Single Page Application with CI/CD
**Stack:** PHP 8.1, Composer, PHPUnit, Docker, GitLab CI/CD, Kubernetes, AWS EKS

## Project Structure

```
Project_PhpSpaDockerExecutor/
├── src/                    # PHP source code
│   └── Calculator.php      # Sample class with arithmetic operations
├── public/                 # Public web root
│   └── index.php          # Main entry point (styled landing page)
├── tests/                  # PHPUnit tests
│   └── CalculatorTest.php # Unit tests for Calculator class
├── k8s/                    # Kubernetes manifests
│   └── application.yaml   # Deployment + Service + HPA
├── composer.json          # PHP dependencies
├── Dockerfile             # Multi-stage Docker build
├── .gitlab-ci.yml         # CI/CD pipeline (5 stages)
├── phpunit.xml            # PHPUnit configuration
├── .env.example           # Environment template
└── .gitignore             # Git ignore rules
```

## Key Concepts

### 1. Self-Managed GitLab Runner with Docker Executor

This project uses a self-managed GitLab Runner configured with Docker executor:

```yaml
tags:
  - ec2
  - php
```

The Docker executor runs each job in a fresh container, providing isolation and consistency.

### 2. Docker-in-Docker (DinD)

The package stage uses DinD service to build Docker images inside a container:

```yaml
services:
  - docker:20.10-dind
```

This allows Docker commands (`docker build`, `docker push`) inside the CI/CD pipeline.

### 3. Kubernetes Deployment

The application deploys to AWS EKS with:
- Deployment (3 replicas, rolling updates)
- LoadBalancer Service (Classic LB on AWS)
- Horizontal Pod Autoscaler

### 4. GitLab Container Registry

Docker images are pushed to GitLab's built-in container registry:
- `$CI_REGISTRY_IMAGE:$CI_COMMIT_SHA`
- `$CI_REGISTRY_IMAGE:latest`

## Common Tasks

### Adding a New PHP Class

1. Create file in `src/` directory
2. Follow PSR-4 autoloading (namespace `App\`)
3. Add corresponding test in `tests/`
4. Update `composer.json` if needed

### Modifying the CI/CD Pipeline

The pipeline has 5 stages:
1. **build** - `composer install`
2. **lint** - `php -l` syntax check
3. **test** - SAST + PHPUnit
4. **package** - Docker build & push
5. **deploy** - EKS deployment

To add a stage:
```yaml
stages:
  - build
  - lint
  - test
  - new-stage  # Add here
  - package
  - deploy
```

### Updating Kubernetes Configuration

Edit `k8s/application.yaml`:
- Replicas: `spec.replicas`
- Resources: `spec.template.spec.containers[0].resources`
- Environment: `spec.template.spec.containers[0].env`

### Adding Environment Variables

1. Add to `.env.example` for documentation
2. For CI/CD: GitLab Settings > CI/CD > Variables
3. For Kubernetes: Add to deployment spec under `env`

## Commands Reference

### Local Development
```bash
composer install        # Install dependencies
composer serve          # Start PHP server
composer test           # Run tests
composer lint           # Check syntax
```

### Docker
```bash
docker build -t php-spa-app .                    # Build
docker run -p 8000:8000 php-spa-app              # Run
docker login registry.gitlab.com                  # Login
docker push registry.gitlab.com/group/project    # Push
```

### Kubernetes
```bash
kubectl apply -f k8s/application.yaml   # Deploy
kubectl get pods                        # List pods
kubectl logs -l app=php-spa-app        # View logs
kubectl scale deployment php-spa-deployment --replicas=5
```

## Important Files

### .gitlab-ci.yml Structure
- Uses Docker executor for most jobs
- SAST included via GitLab template
- Package stage uses shared runner (no login needed)
- Deploy stage uses AWS CLI image with kubectl

### Dockerfile Features
- Multi-stage build for optimization
- Composer from official image
- Non-root user for security
- Health check configured
- Exposes port 8000

### Kubernetes Manifest
- Deployment with rolling updates
- LoadBalancer service (AWS Classic LB)
- Liveness/Readiness probes
- HPA for auto-scaling

## Troubleshooting Guide

### Pipeline Issues
- **Runner not picking up jobs:** Check tags match
- **Docker build fails:** Verify base image, check disk space
- **SAST timeout:** Increase job timeout or exclude paths

### Deployment Issues
- **Image pull fails:** Verify registry authentication
- **Pods not starting:** Check resource limits, image name
- **Service not accessible:** Wait for LB registration, check security groups

### Local Issues
- **Composer fails:** Check PHP version >= 8.1
- **Tests fail:** Ensure autoloader is generated
- **Server won't start:** Check port 8000 availability

## Code Style

- Follow PSR-12 coding standard
- Use type hints for parameters and return types
- Add PHPDoc comments for public methods
- Keep test coverage above 80%

## Security Considerations

- Never commit `.env` files
- Use GitLab CI/CD variables for secrets
- Keep dependencies updated
- Run SAST on every pipeline
- Use non-root user in containers

## Related Documentation

- [GitLab CI/CD](https://docs.gitlab.com/ee/ci/)
- [Docker](https://docs.docker.com/)
- [Kubernetes](https://kubernetes.io/docs/)
- [AWS EKS](https://docs.aws.amazon.com/eks/)
- [PHPUnit](https://phpunit.de/documentation.html)
- [Composer](https://getcomposer.org/doc/)
