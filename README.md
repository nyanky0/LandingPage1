# LandingPage1 (LandP)

This is a web application project featuring a modern landing page and portfolio interface. The application integrates with SAP B1 and is built using Laravel.

## Project Structure

- `sap-portfolio/`: Contains the main Laravel application source code, including views, controllers, configuration, and frontend assets.
- `.agents/`: Contains specialized AI agent skills and configuration for the workspace.

## Features

- **Modern Portfolio UI**: A sleek, responsive landing page and portfolio design.
- **SAP B1 Integration**: Built-in capabilities to interface with SAP Business One ERP systems.
- **Docker Support**: Includes Docker configuration (`docker-compose.yml`, `Dockerfile`) for easy local development and deployment.
- **Vite & Tailwind**: Modern frontend asset bundling and styling.

## Getting Started

To get started with development, navigate to the `sap-portfolio` directory:

```bash
cd sap-portfolio
cp .env.example .env
composer install
npm install
php artisan key:generate
```

You can start the application using the provided scripts:
- Run `start.bat` to launch the Docker containers and development server.
- Run `stop.bat` to stop the services.

## License

This project is open-source and available under the MIT License.
