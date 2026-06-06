#!/bin/bash
# TrackMyLGA - Initialize with Sample Data

echo "Initializing TrackMyLGA with sample data..."

# Check if containers are running
if ! docker-compose ps | grep -q "Up"; then
    echo "Starting containers..."
    docker-compose up -d
    sleep 10
fi

# Wait for MySQL to be ready
echo "Waiting for database..."
docker-compose exec -T db mysqladmin ping -h localhost -u root -proot --silent

# Insert sample LGAs
echo "Inserting sample LGAs..."
docker-compose exec -T db mysql -u trackuser -ptrackuser trackmylga <<EOF
INSERT INTO lgas (name, state, budget_allocation) VALUES
('Ikeja', 'Lagos', 500000000),
('Amuwo-Odofin', 'Lagos', 350000000),
('Lagos Island', 'Lagos', 300000000),
('Surulere', 'Lagos', 400000000),
('Isolo', 'Lagos', 380000000),
('Alimosho', 'Lagos', 450000000),
('Ejigbo', 'Lagos', 320000000),
('Ikorodu', 'Lagos', 370000000),
('Kosofe', 'Lagos', 360000000),
('Mushin', 'Lagos', 340000000);
EOF

# Insert sample projects
echo "Inserting sample projects..."
docker-compose exec -T db mysql -u trackuser -ptrackuser trackmylga <<EOF
INSERT INTO projects (lga_id, title, category, allocated_budget, start_date, expected_completion, status, description) VALUES
(1, 'Lekki-Epe Expressway Rehabilitation', 'Road', 150000000, '2023-06-01', '2024-12-31', 'In Progress', 'Major highway rehabilitation project spanning 50km with capacity expansion from 4 to 6 lanes.'),
(1, 'Lekki Medical Center Construction', 'Clinic', 80000000, '2023-09-15', '2025-06-30', 'In Progress', 'State-of-the-art medical facility with emergency, surgical, and diagnostic departments.'),
(2, 'Amuwo-Odofin Drainage Project', 'Infrastructure', 50000000, '2024-01-01', '2024-11-30', 'Planned', 'Comprehensive stormwater drainage system to reduce flooding in residential areas.'),
(3, 'Lagos Island Primary School Renovation', 'School', 45000000, '2023-08-01', '2024-09-30', 'Completed', 'Complete renovation including new classrooms, laboratory, and library facility.'),
(4, 'Surulere Water Supply Project', 'Infrastructure', 60000000, '2024-02-01', '2025-02-28', 'In Progress', 'Installation of modern water supply system with treatment facility.'),
(5, 'Isolo Sports Complex Development', 'Community', 120000000, '2023-12-01', '2025-03-31', 'In Progress', 'Multi-purpose sports facility with football pitch, basketball court, and Olympic-size pool.'),
(6, 'Alimosho Secondary School Construction', 'School', 95000000, '2024-03-01', '2025-12-31', 'In Progress', 'New secondary school with 40 classrooms, library, and technology hub.'),
(7, 'Ejigbo Road Network Upgrade', 'Road', 70000000, '2023-10-01', '2024-12-31', 'In Progress', 'Rehabilitation of major roads with streetlights and drainage systems.'),
(8, 'Ikorodu Health Center Expansion', 'Clinic', 55000000, '2024-01-15', '2024-10-30', 'In Progress', 'Expansion of existing health center with new maternity and pediatric wings.'),
(9, 'Kosofe Community Market Reconstruction', 'Commerce', 40000000, '2023-11-01', '2024-08-31', 'Completed', 'Reconstruction of market with modern stalls and facilities.');
EOF

echo "✓ Sample data inserted successfully!"
echo ""
echo "Sample LGAs and Projects are now available:"
echo "  - 10 Local Government Areas"
echo "  - 9 Projects across different categories"
echo ""
echo "Access the application at: http://localhost:8080"
