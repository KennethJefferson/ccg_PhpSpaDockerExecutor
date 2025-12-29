# Changelog

All notable changes to the PHP SPA Docker Executor project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Planned
- Add database integration (PostgreSQL/MySQL)
- Implement API endpoints
- Add Redis caching layer
- Integrate Prometheus metrics
- Add Helm chart for Kubernetes deployment

---

## [1.0.0] - 2024-01-15

### Added
- Initial PHP 8.1 Single Page Application
- **Source Code**
  - `src/Calculator.php` - Calculator class with arithmetic operations
  - `public/index.php` - Main entry point with styled landing page
  - `tests/CalculatorTest.php` - Comprehensive PHPUnit tests

- **CI/CD Pipeline** (`.gitlab-ci.yml`)
  - Build stage with Composer dependency installation
  - Lint stage for PHP syntax checking
  - Test stage with SAST and PHPUnit
  - Package stage with Docker image build and push
  - Deploy stage for EKS deployment

- **Docker Support**
  - Multi-stage Dockerfile for optimized builds
  - PHP 8.1 CLI base image
  - Composer integration
  - Non-root user for security
  - Health check configuration

- **Kubernetes Manifests** (`k8s/application.yaml`)
  - Deployment with 3 replicas
  - Rolling update strategy
  - Liveness and readiness probes
  - LoadBalancer service type
  - Horizontal Pod Autoscaler

- **Documentation**
  - `README.md` - Project overview and quick start
  - `USAGE.md` - Detailed usage instructions
  - `CLAUDE.md` - AI assistant instructions
  - `.env.example` - Environment variable template

- **Configuration Files**
  - `composer.json` - PHP dependencies
  - `phpunit.xml` - PHPUnit configuration
  - `.gitignore` - Git ignore rules

### Infrastructure
- Self-managed GitLab Runner with Docker executor
- AWS EKS cluster deployment
- Classic Load Balancer for external access
- GitLab Container Registry for image storage

### Security
- SAST (Static Application Security Testing)
- Non-root container execution
- Read-only root filesystem (where applicable)
- Security context configuration

---

## [0.2.0] - 2024-01-10

### Added
- Docker containerization support
- Docker-in-Docker (DinD) service for CI/CD
- Container Registry push functionality
- Multi-stage Docker builds

### Changed
- Updated PHP version to 8.1
- Improved Dockerfile efficiency

---

## [0.1.0] - 2024-01-05

### Added
- Basic PHP project structure
- Composer configuration
- PHPUnit testing framework
- Simple Calculator class
- PHP lint checking

### Notes
- Initial project setup
- Local development environment configuration

---

## Version History Summary

| Version | Date | Highlights |
|---------|------|------------|
| 1.0.0 | 2024-01-15 | Full CI/CD pipeline with EKS deployment |
| 0.2.0 | 2024-01-10 | Docker containerization |
| 0.1.0 | 2024-01-05 | Initial project structure |

---

## Upgrade Notes

### Upgrading to 1.0.0

1. Update GitLab Runner to support Docker executor
2. Configure AWS credentials in CI/CD variables
3. Create EKS cluster if not exists
4. Update Kubernetes manifests with correct image registry

### Breaking Changes

- None in this release

---

## Contributors

- DevOps Engineer - Initial implementation
- Generated from GitLab SPA Project course transcripts
