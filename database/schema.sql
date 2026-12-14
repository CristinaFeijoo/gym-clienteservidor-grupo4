-- Script de creación de base de datos para el sistema de Gimnasio
-- Este script crea las tablas en el SERVIDOR de base de datos PostgreSQL

-- Crear base de datos (ejecutar como superusuario)
-- CREATE DATABASE gimnasio_db;
-- \c gimnasio_db;

-- Tabla de Miembros
CREATE TABLE IF NOT EXISTS members (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    registration_date DATE NOT NULL DEFAULT CURRENT_DATE,
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'suspended')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Clases
CREATE TABLE IF NOT EXISTS classes (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    schedule_time TIME NOT NULL,
    schedule_days VARCHAR(50) NOT NULL, -- Ej: 'Lunes, Miércoles, Viernes'
    capacity INTEGER NOT NULL CHECK (capacity > 0),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Tipos de Membresía
CREATE TABLE IF NOT EXISTS membership_types (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_days INTEGER NOT NULL CHECK (duration_days > 0),
    description TEXT
);

-- Tabla de Pagos
CREATE TABLE IF NOT EXISTS payments (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    membership_type_id INTEGER NOT NULL REFERENCES membership_types(id),
    amount DECIMAL(10, 2) NOT NULL CHECK (amount >= 0),
    payment_date DATE NOT NULL DEFAULT CURRENT_DATE,
    payment_method VARCHAR(50) DEFAULT 'cash' CHECK (payment_method IN ('cash', 'card', 'transfer')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo para tipos de membresía
INSERT INTO membership_types (name, price, duration_days, description) VALUES
    ('Mensual', 50.00, 30, 'Membresía mensual estándar'),
    ('Trimestral', 135.00, 90, 'Membresía trimestral con descuento'),
    ('Anual', 500.00, 365, 'Membresía anual con máximo descuento')
ON CONFLICT (name) DO NOTHING;

-- Insertar datos de ejemplo
INSERT INTO members (name, email, phone, registration_date) VALUES
    ('Juan Pérez', 'juan.perez@email.com', '0987654321', '2024-01-15'),
    ('María García', 'maria.garcia@email.com', '0987654322', '2024-02-20'),
    ('Carlos López', 'carlos.lopez@email.com', '0987654323', '2024-03-10')
ON CONFLICT (email) DO NOTHING;

INSERT INTO classes (name, instructor, schedule_time, schedule_days, capacity, description) VALUES
    ('Yoga Matutino', 'Ana Martínez', '08:00:00', 'Lunes, Miércoles, Viernes', 20, 'Clase de yoga para principiantes'),
    ('CrossFit', 'Pedro Rodríguez', '18:00:00', 'Martes, Jueves, Sábado', 15, 'Entrenamiento de alta intensidad'),
    ('Pilates', 'Laura Sánchez', '10:00:00', 'Lunes, Miércoles, Viernes', 18, 'Clase de pilates para fortalecimiento')
ON CONFLICT DO NOTHING;

-- Tabla de Dietas Semanales (Grupo #4 - Alimentación)
CREATE TABLE IF NOT EXISTS weekly_diets (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    nutritionist VARCHAR(100) NOT NULL,
    goal VARCHAR(50) NOT NULL CHECK (goal IN ('deficit', 'maintenance', 'hypertrophy')),
    daily_calories INTEGER NOT NULL CHECK (daily_calories > 0),
    monday_plan TEXT NOT NULL,
    tuesday_plan TEXT NOT NULL,
    wednesday_plan TEXT NOT NULL,
    thursday_plan TEXT NOT NULL,
    friday_plan TEXT NOT NULL,
    saturday_plan TEXT NOT NULL,
    sunday_plan TEXT NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO weekly_diets (
    member_id, nutritionist, goal, daily_calories,
    monday_plan, tuesday_plan, wednesday_plan, thursday_plan,
    friday_plan, saturday_plan, sunday_plan, notes
)
SELECT
    m.id,
    'Dra. Valeria Gómez',
    'hypertrophy',
    2600,
    'Desayuno: Avena con claras | Almuerzo: Pechuga de pollo y arroz integral | Cena: Salmón con camote',
    'Desayuno: Huevos revueltos y pan integral | Almuerzo: Carne magra y quinua | Cena: Atún con ensalada',
    'Desayuno: Batido proteico y banano | Almuerzo: Pavo al horno y pasta integral | Cena: Tortilla de espinaca',
    'Desayuno: Yogur griego y frutos secos | Almuerzo: Pescado blanco y papa cocida | Cena: Pollo a la plancha',
    'Desayuno: Pan tostado con aguacate y huevo | Almuerzo: Lomo salteado ligero | Cena: Crema de verduras y pollo',
    'Desayuno: Panqueques de avena | Almuerzo: Arroz con pollo y vegetales | Cena: Ensalada César con pollo',
    'Desayuno: Fruta picada y tortilla | Almuerzo: Comida libre controlada | Cena: Sopa ligera de vegetales',
    'Hidratación mínima de 2.5 litros diarios'
FROM members m
WHERE m.email = 'juan.perez@email.com'
AND NOT EXISTS (SELECT 1 FROM weekly_diets WHERE member_id = m.id);

-- ============================================================================
-- MÓDULO 1: Servicios del Gimnasio
-- ============================================================================
CREATE TABLE IF NOT EXISTS services (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_minutes INTEGER NOT NULL CHECK (duration_minutes > 0),
    description TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO services (name, category, price, duration_minutes, description, status)
SELECT 'Evaluación Física Integral', 'Valoración', 25.00, 45, 'Medición de IMC, porcentaje graso y postura', 'active'
WHERE NOT EXISTS (SELECT 1 FROM services WHERE name = 'Evaluación Física Integral');

INSERT INTO services (name, category, price, duration_minutes, description, status)
SELECT 'Entrenamiento Personalizado', 'Entrenamiento', 35.00, 60, 'Sesión individual con entrenador certificado', 'active'
WHERE NOT EXISTS (SELECT 1 FROM services WHERE name = 'Entrenamiento Personalizado');

-- ============================================================================
-- MÓDULO 2: Casilleros
-- ============================================================================
CREATE TABLE IF NOT EXISTS lockers (
    id SERIAL PRIMARY KEY,
    locker_number VARCHAR(20) UNIQUE NOT NULL,
    zone VARCHAR(50) NOT NULL,
    size VARCHAR(20) NOT NULL CHECK (size IN ('small', 'medium', 'large')),
    member_id INTEGER REFERENCES members(id) ON DELETE SET NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'available' CHECK (status IN ('available', 'occupied', 'maintenance')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO lockers (locker_number, zone, size, member_id, status, notes)
VALUES
    ('C-101', 'Vestidor Hombres', 'medium', 1, 'occupied', 'Asignado con llave duplicada'),
    ('C-102', 'Vestidor Hombres', 'large', NULL, 'available', 'Disponible'),
    ('C-201', 'Vestidor Mujeres', 'medium', 2, 'occupied', 'Asignado mensual')
ON CONFLICT (locker_number) DO NOTHING;

-- ============================================================================
-- MÓDULO 3: Rutinas de Ejercicios
-- ============================================================================
CREATE TABLE IF NOT EXISTS workout_routines (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    instructor_name VARCHAR(100) NOT NULL,
    name VARCHAR(100) NOT NULL,
    level VARCHAR(20) NOT NULL CHECK (level IN ('beginner', 'intermediate', 'advanced')),
    goal VARCHAR(100) NOT NULL,
    days_per_week INTEGER NOT NULL CHECK (days_per_week BETWEEN 1 AND 7),
    exercises TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO workout_routines (member_id, instructor_name, name, level, goal, days_per_week, exercises)
SELECT 1, 'Pedro Rodríguez', 'Fuerza Tren Superior e Inferior', 'intermediate', 'Hipertrofia muscular', 4,
       'Día 1: Press banca 4x10, Remo con barra 4x10 | Día 2: Sentadilla 4x8, Peso muerto 3x8'
WHERE NOT EXISTS (SELECT 1 FROM workout_routines WHERE name = 'Fuerza Tren Superior e Inferior');

-- ============================================================================
-- MÓDULO 5: Control de Accesos
-- ============================================================================
CREATE TABLE IF NOT EXISTS gym_accesses (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    access_type VARCHAR(20) NOT NULL CHECK (access_type IN ('entry', 'exit')),
    zone VARCHAR(60) NOT NULL,
    access_method VARCHAR(20) NOT NULL CHECK (access_method IN ('card', 'qr', 'biometric', 'manual')),
    access_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO gym_accesses (member_id, access_type, zone, access_method, notes)
SELECT 1, 'entry', 'Sala de Pesas', 'qr', 'Ingreso sin novedad'
WHERE NOT EXISTS (SELECT 1 FROM gym_accesses WHERE member_id = 1 AND zone = 'Sala de Pesas');

-- ============================================================================
-- MÓDULO 6: Productos del Gimnasio
-- ============================================================================
CREATE TABLE IF NOT EXISTS products (
    id SERIAL PRIMARY KEY,
    sku VARCHAR(40) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(30) NOT NULL CHECK (category IN ('supplement', 'beverage', 'accessory', 'apparel')),
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (sku, name, category, price, stock, description)
VALUES
    ('PROD-001', 'Proteína Whey 2 lb', 'supplement', 58.00, 15, 'Aislado de suero sabor vainilla'),
    ('PROD-002', 'Bebida Isotónica 500ml', 'beverage', 2.50, 40, 'Hidratación con electrolitos'),
    ('PROD-003', 'Guantes de Entrenamiento', 'accessory', 18.00, 12, 'Muñequera reforzada talla M/L')
ON CONFLICT (sku) DO NOTHING;