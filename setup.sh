#!/bin/bash

# Backend structure
mkdir -p backend/app/{controllers,models,middleware,config,routes}
mkdir -p backend/public
mkdir -p backend/database

# Frontend structure
mkdir -p frontend/src/{components,pages,services,context,utils,assets}
mkdir -p frontend/public

echo "Project structure created successfully!"
