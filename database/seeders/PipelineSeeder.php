<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use Illuminate\Database\Seeder;

class PipelineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salesDept = Department::where('slug', 'sales')->first()
            ?? Department::first();

        $procurementDept = Department::where('slug', 'operations')->first()
            ?? $salesDept;

        // 1. Sales Pipeline
        $salesPipeline = Pipeline::firstOrCreate(
            ['name' => 'Solar Sales & Project Development Pipeline'],
            [
                'department_id' => $salesDept?->id,
                'type' => 'sales',
                'description' => 'Primary pipeline for acquiring solar Engineering, Procurement, and Construction, Power Purchase Agreement, and rooftop commercial projects.',
                'is_default' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $salesStages = [
            ['name' => 'New Lead / Inbound', 'color' => '#3b82f6', 'probability' => 10, 'sort_order' => 1],
            ['name' => 'Site Audit & Feasibility', 'color' => '#8b5cf6', 'probability' => 25, 'sort_order' => 2],
            ['name' => 'Technical Proposal & Quotation', 'color' => '#f59e0b', 'probability' => 50, 'sort_order' => 3],
            ['name' => 'Contract Negotiation', 'color' => '#ec4899', 'probability' => 75, 'sort_order' => 4],
            ['name' => 'Power Purchase Agreement / Engineering, Procurement, and Construction Signed (Won)', 'color' => '#10b981', 'probability' => 100, 'is_won' => true, 'sort_order' => 5],
            ['name' => 'Closed Lost', 'color' => '#ef4444', 'probability' => 0, 'is_lost' => true, 'sort_order' => 6],
        ];

        foreach ($salesStages as $stg) {
            PipelineStage::firstOrCreate(
                ['pipeline_id' => $salesPipeline->id, 'name' => $stg['name']],
                array_merge($stg, ['pipeline_id' => $salesPipeline->id])
            );
        }

        // 2. Procurement Pipeline
        $procurementPipeline = Pipeline::firstOrCreate(
            ['name' => 'Solar Procurement & Supply Chain Pipeline'],
            [
                'department_id' => $procurementDept?->id,
                'type' => 'procurement',
                'description' => 'Pipeline for vendor selection, Request for Quotation, Purchase Order, and material shipment tracking.',
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $procurementStages = [
            ['name' => 'Request for Quotation Issued', 'color' => '#06b6d4', 'probability' => 20, 'sort_order' => 1],
            ['name' => 'Vendor Bids Received', 'color' => '#3b82f6', 'probability' => 40, 'sort_order' => 2],
            ['name' => 'Purchase Order Issued', 'color' => '#f59e0b', 'probability' => 70, 'sort_order' => 3],
            ['name' => 'In Transit / Logistics', 'color' => '#8b5cf6', 'probability' => 90, 'sort_order' => 4],
            ['name' => 'Delivered to Site', 'color' => '#10b981', 'probability' => 100, 'is_won' => true, 'sort_order' => 5],
        ];

        foreach ($procurementStages as $stg) {
            PipelineStage::firstOrCreate(
                ['pipeline_id' => $procurementPipeline->id, 'name' => $stg['name']],
                array_merge($stg, ['pipeline_id' => $procurementPipeline->id])
            );
        }
    }
}
