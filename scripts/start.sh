#!/bin/bash
# TrackMyLGA - Start Development Environment

set -e

echo "=========================================="
echo "TrackMyLGA - Local Governance Transparency"
echo "=========================================="
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed. Please install Docker to continue."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose to continue."
    exit 1
fi

echo "Starting TrackMyLGA containers..."
docker-compose up -d

echo ""
echo "⏳ Waiting for services to be ready..."
sleep 5

# Check if services are running
if docker-compose ps | grep -q "php-app.*Up"; then
    echo "✓ PHP application is running"
else
    echo "❌ PHP application failed to start"
    docker-compose logs php-app
    exit 1
fi

if docker-compose ps | grep -q "db.*Up"; then
    echo "✓ Database is running"
else
    echo "❌ Database failed to start"
    docker-compose logs db
    exit 1
fi

echo ""
echo "=========================================="
echo "✓ TrackMyLGA is ready!"
echo "=========================================="
echo ""
echo "Access the application at:"
echo "  🌐 http://localhost:8080"
echo ""
echo "Useful commands:"
echo "  View logs:        docker-compose logs -f"
echo "  Stop containers:  docker-compose down"
echo "  Rebuild images:   docker-compose up --build"
echo ""
echo "Initialize sample data (optional):"
echo "  bash scripts/init-sample-data.sh"
echo ""
