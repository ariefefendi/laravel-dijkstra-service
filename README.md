# Laravel Dijkstra Service

A lightweight and reusable **Laravel 11** service implementing **Dijkstra's Shortest Path Algorithm** for weighted graph traversal.

The algorithm is encapsulated inside Laravel's **Service Layer**, making it easy to integrate into RESTful APIs, GIS applications, indoor navigation, smart buildings, warehouse management, logistics systems, and any application requiring shortest-path calculations.

---

## Features

- Dijkstra's Shortest Path Algorithm
- Laravel 11 Compatible
- Service-Oriented Architecture
- Weighted Graph Traversal
- Shortest Route Calculation
- Path Reconstruction (Backtracking)
- Early Termination Optimization
- Processing Statistics
- Eloquent ORM Integration
- REST API Ready
- Clean & Well Documented Code
- Easy to Extend

---

# Use Cases

This service can be integrated into applications such as:

- 🗺 Indoor Navigation
- 🏢 Smart Building
- 🏥 Hospital Navigation
- 🎓 Campus Navigation
- 🚚 Logistics & Delivery
- 📦 Warehouse Routing
- 🌍 GIS (Geographic Information System)
- 🚦 Smart City
- 🚖 Transportation System
- 📍 Route Optimization

---

# Technology Stack

| Component | Technology |
|-----------|------------|
| Framework | Laravel 11.31 |
| Language | PHP 8.2+ |
| ORM | Laravel Eloquent |
| Database | MySQL |
| Frontend Build | Vite 6 |
| CSS Framework | Tailwind CSS 3 |
| HTTP Client | Axios |
| CSS Processing | PostCSS + Autoprefixer |
| Algorithm | Dijkstra's Shortest Path |

---

# Requirements

- PHP 8.2+
- Composer
- Node.js 20+
- NPM
- MySQL / MariaDB
- Laravel 11.31

---

# Installation

Clone repository

```bash
git clone https://github.com/yourusername/laravel-dijkstra-service.git
```

Move into project

```bash
cd laravel-dijkstra-service
```

Install Composer dependencies

```bash
composer install
```

Install Node dependencies

```bash
npm install
```

Copy environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Configure database inside

```
.env
```

Run migration

```bash
php artisan migrate
```

Start development server

```bash
php artisan serve
```

Run Vite

```bash
npm run dev
```

---

# Project Structure

```
app/
│
├── Models/
│   ├── Nodes.php
│   └── Edges.php
│
├── Services/
│   └── DijkstraService.php
│
├── Http/
│
└── ...
```

The shortest path algorithm is isolated inside the **Service Layer**, allowing it to be reused throughout the application without duplicating business logic.

---

# Database Model

```
Nodes
-------
id
name
...

Edges
-------
id
from_node_id
to_node_id
distance
```

Example

```
Node A ----10---- Node B
   \
    \5
     \
     Node C
```

---

# Dijkstra Architecture

```mermaid
flowchart TD

A[Start Node]

B[Initialize Distance]

C["Distance(Start)=0"]

D[Insert Start Node Into Queue]

E[Select Node with Minimum Distance]

F[Load Connected Edges]

G[Calculate Alternative Distance]

H{Shorter Distance?}

I[Update Distance]

J[Save Previous Node]

K[Insert Neighbor Into Queue]

L{Destination Reached?}

M[Continue Processing]

N[Rebuild Shortest Path]

O[Return Result]

A --> B
B --> C
C --> D
D --> E
E --> F
F --> G
G --> H

H -- Yes --> I
I --> J
J --> K
K --> L

H -- No --> L

L -- No --> M
M --> E

L -- Yes --> N
N --> O
```

---

# Algorithm Workflow

1. Initialize the starting node.
2. Set the starting distance to **0**.
3. Insert the start node into the processing queue.
4. Select the node with the smallest distance.
5. Retrieve all connected edges.
6. Calculate the alternative distance.
7. Compare with the current shortest distance.
8. Update the neighbor if a shorter path is found.
9. Repeat until the destination node is reached.
10. Reconstruct the shortest path using backtracking.
11. Return the final result.

---

# Method

```php
calculate(int $startId, int $endId)
```

---

# Parameters

| Parameter | Description |
|------------|-------------|
| startId | Starting Node ID |
| endId | Destination Node ID |

---

# Return Value

```php
[
    "path" => [1,4,8,10],
    "distance" => 135.6,
    "processed_nodes" => 12
]
```

| Field | Description |
|--------|-------------|
| path | Ordered list of node IDs |
| distance | Total shortest distance |
| processed_nodes | Number of processed nodes |

---

# Internal Data Structures

The algorithm maintains three internal collections.

## Distance

Stores the shortest known distance from the starting node.

```php
$dist
```

---

## Previous Node

Stores the previous node for path reconstruction.

```php
$prev
```

---

## Queue

Stores candidate nodes to be processed.

```php
$queue
```

---

# Complexity

Current implementation

```
O(V² + E)
```

Where

- **V** = Number of Nodes
- **E** = Number of Edges

Current implementation uses a PHP array as a lightweight priority queue.

For large-scale graphs, replacing it with **SplPriorityQueue** reduces the complexity to

```
O((V + E) log V)
```

---

# Advantages

- Lightweight implementation
- Easy to understand
- Easy to integrate
- Framework independent algorithm
- Reusable Laravel Service
- Early Stop Optimization
- Backtracking Path Reconstruction
- Suitable for medium-sized graphs

---

# Limitations

- Edge weights must be non-negative.
- Array-based queue is less efficient than a binary heap.
- Graph edges are queried from the database during execution.
- Large datasets may benefit from caching graph data in memory.

---

# Example Usage

```php
use App\Services\DijkstraService;

$dijkstra = new DijkstraService();

$result = $dijkstra->calculate(1, 15);

return response()->json($result);
```

Output

```json
{
    "path":[1,5,7,10,15],
    "distance":87.4,
    "processed_nodes":9
}
```

---

# Future Improvements

- Binary Heap (SplPriorityQueue)
- A* Algorithm
- Bellman-Ford Algorithm
- Floyd-Warshall Algorithm
- Bidirectional Dijkstra
- Graph Cache
- PHPUnit Test Coverage
- Benchmark Performance
- Composer Package Support

---

# License

This project is released under the MIT License.

---

# Author

**Arif Efendi**

Software Engineer | Backend Developer | Laravel Developer

GitHub

```
https://github.com/yourusername
```
