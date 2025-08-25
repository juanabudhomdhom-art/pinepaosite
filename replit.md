# Replit.md

## Overview

PinePau is a modern e-commerce web application for a traditional Indonesian bakpau (steamed bun) business. The application features a customer-facing storefront with product catalog, shopping cart functionality, and WhatsApp integration for order processing. It also includes an admin dashboard for product management. The app is built as a full-stack TypeScript application with a React frontend and Express backend, designed to provide a seamless ordering experience for customers while enabling easy product management for administrators.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Frontend Architecture
- **Framework**: React 18 with TypeScript using Vite as the build tool
- **Routing**: Wouter for client-side routing with support for home, admin login, and admin dashboard pages
- **UI Components**: Radix UI primitives with shadcn/ui component library for consistent design
- **Styling**: Tailwind CSS with custom brand colors and responsive design
- **State Management**: React Context API for cart management and TanStack Query for server state
- **Form Handling**: React Hook Form with Zod validation for type-safe form management

### Backend Architecture
- **Framework**: Express.js server with TypeScript
- **API Design**: RESTful API with routes for products, orders, and user management
- **Database ORM**: Drizzle ORM for type-safe database operations
- **Validation**: Zod schemas for request/response validation shared between client and server
- **Development Setup**: Hot module replacement and runtime error handling via Vite plugins

### Data Storage
- **Database**: PostgreSQL with Neon serverless hosting
- **Schema**: Three main entities - users (with admin roles), products (with categories and pricing), and orders (with customer details and cart items)
- **Connection**: Connection pooling with WebSocket support for serverless environments
- **Migrations**: Drizzle Kit for database schema management and migrations

### Authentication & Authorization
- **Admin Authentication**: Simple username/password authentication for admin users
- **Session Management**: Express sessions with PostgreSQL session store
- **Role-based Access**: Boolean admin flag in user schema for administrative permissions
- **API Protection**: Middleware for protecting admin-only routes

### External Integrations
- **WhatsApp Business API**: Deep linking integration for order processing via WhatsApp messages
- **Image Hosting**: Unsplash integration for product images with fallback support
- **Font Services**: Google Fonts integration for typography (Poppins, Architects Daughter, DM Sans)
- **Icons**: Font Awesome icons for consistent iconography throughout the application

## External Dependencies

### Core Technologies
- **Database**: PostgreSQL via Neon serverless platform (@neondatabase/serverless)
- **ORM**: Drizzle ORM for database operations with PostgreSQL adapter
- **UI Framework**: React with Radix UI primitives for accessible components
- **Styling**: Tailwind CSS with PostCSS for utility-first styling
- **Validation**: Zod for runtime type checking and validation

### Development Tools
- **Build Tool**: Vite with React plugin for fast development and building
- **TypeScript**: Full TypeScript support across frontend, backend, and shared code
- **Linting**: ESLint configuration for code quality
- **Session Storage**: connect-pg-simple for PostgreSQL session management

### Third-party Services
- **WhatsApp Integration**: Direct messaging integration for order processing
- **CDN Services**: Unsplash for product imagery
- **Font Services**: Google Fonts for web typography
- **Icon Libraries**: Font Awesome for consistent iconography

### UI/UX Libraries
- **Component Library**: shadcn/ui built on Radix UI primitives
- **Data Fetching**: TanStack Query for server state management
- **Form Management**: React Hook Form with Hookform resolvers
- **Animations**: Class Variance Authority for component variants
- **Utility Functions**: clsx for conditional CSS classes and date-fns for date manipulation