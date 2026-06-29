<?php

/**
 * --------------------------------------------------------------------------
 * DijkstraService
 * --------------------------------------------------------------------------
 *
 * Calculates the shortest path between two nodes using Dijkstra's Algorithm.
 *
 * Responsibilities:
 * - Compute the shortest route.
 * - Calculate total travel distance.
 * - Reconstruct the optimal path.
 * - Provide processing statistics.
 *
 * Algorithm:
 * - Dijkstra Shortest Path
 *
 * Time Complexity:
 * - Current: O(V² + E)
 * - Optimized (Priority Queue): O((V + E) log V)
 *
 * Author: Arif Efendi
 * Version: 1.0
 */
 
namespace App\Services;

use App\Models\Edges;

/**
 * Class DijkstraService
 * 
 * Service untuk menghitung jalur terpendek (Shortest Path)
 * menggunakan algoritma Dijkstra.
 * 
 */
class DijkstraService
{
    /**
     * Calculate the shortest path between two nodes.
     *
     * @param int $startId Starting node ID.
     * @param int $endId   Destination node ID.
     *
     * @return array{
     *     path: int[],
     *     distance: float,
     *     processed_nodes: int
     * }
     */
    public function calculate($startId, $endId)
    {
        // ================================
        // Inisialisasi struktur data
        // ================================
        $dist = [];   // menyimpan jarak terpendek ke setiap node
        $prev = [];   // menyimpan jejak node sebelumnya (untuk rebuild path)
       
        // Lightweight priority queue.
        // Stores candidate nodes ordered by their current shortest distance.
        $queue = [];

        // Initialize the starting node with distance 0.
        $dist[$startId] = 0;
        $queue[$startId] = 0;
        
        // Number of processed nodes (performance statistics).
        $processed = 0; // counter performa

        // ================================
        // Proses utama algoritma Dijkstra
        // ================================
        while (!empty($queue)) {

            // Ambil node dengan jarak paling kecil
            $u = array_search(min($queue), $queue);
            unset($queue[$u]);
            
            // Stop processing as soon as the destination node is reached.
            // Early stop if reached
            if ($u == $endId) break;
            
            /**
             * Ambil semua edge yang terhubung dengan node saat ini
             * (baik sebagai from_node maupun to_node)
             */
            $edges = Edges::where('from_node_id', $u)
                        ->orWhere('to_node_id', $u)
                        ->get();

            foreach ($edges as $edge) {
                // Determine the neighboring node connected by the current edge. (Tentukan node tetangga)
                $neighbor = ($edge->from_node_id == $u)
                    ? $edge->to_node_id
                    : $edge->from_node_id;


                // Retrieve the edge weight (travel distance). (Ambil bobot/jarak edge)
                $weight = (float) $edge->distance;
                
                // Skip if invalid
                if ($weight <= 0) continue;

                // Calculate the alternative distance through the current node. (Hitung jarak alternatif)
                $alt = $dist[$u] + $weight;
                
                 /**
                 * Relax the edge.
                 *
                 * Update the shortest distance if:
                 * - The neighbor has not been visited.
                 * - A shorter path has been found.
                 */
                if (!isset($dist[$neighbor]) || $alt < $dist[$neighbor]) {

                    $dist[$neighbor] = $alt;   // update jarak
                    $prev[$neighbor] = $u;    // simpan jejak
                    $queue[$neighbor] = $alt; // masukkan ke queue
                }
            }

            $processed++;
        }

        // ================================
        // Jika tidak ditemukan jalur
        // ================================
        if (!isset($dist[$endId])) {
            return [
                'path' => [],
                'distance' => INF,
                'processed_nodes' => $processed
            ];
        }

        // ================================
        // Reconstruct the shortest path using backtracking. [ Rebuild path (backtracking) ]
        // ================================
        $path = [];
        $u = $endId;

        // Telusuri dari end ke start
        while (isset($prev[$u])) {
            array_unshift($path, $u);
            $u = $prev[$u];
        }

        // Tambahkan node awal
        array_unshift($path, $startId);

        // ================================
        // Return the shortest path and statistics. (Return hasil akhir)
        // ================================
        return [
            'path' => $path,
            'distance' => round($dist[$endId], 2),
            'processed_nodes' => $processed
        ];
    }
}


/**
 * Algorithm Flow
 * -----------------------------------------
 *
 * 1. Initialize the starting node.
 * 2. Set the starting distance to zero.
 * 3. Repeatedly select the node with the
 *    minimum tentative distance.
 * 4. Explore all neighboring nodes.
 * 5. Relax every edge.
 * 6. Repeat until the destination is reached.
 * 7. Reconstruct the shortest path.
 * 8. Return the result.
 */


/**
 * ==========================================
 * RINGKASAN FLOW
 * ==========================================
 * 
 * 1. Set start node = 0
 * 2. get node with minimum distance
 * 3. Update all them neighbor
 * 4. save distance trail (prev) (jejak)
 * 5. reload until finish
 * 6. Rebuild path from back
 * 7. Return result
 * 
 **/