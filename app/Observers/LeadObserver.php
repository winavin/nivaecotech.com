<?php

namespace App\Observers;

use App\Models\Lead;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\Chat\Models\ChatRoom;

class LeadObserver
{
    /**
     * Handle the Lead "creating" event.
     */
    public function creating(Lead $lead): void
    {
        if (! $lead->position && $lead->pipeline_stage_id) {
            $max = (int) Lead::where('pipeline_stage_id', $lead->pipeline_stage_id)->max('position');
            $lead->position = $max ? $max + 1 : 1;
        }
    }

    /**
     * Handle the Lead "updating" event.
     */
    public function updating(Lead $lead): void
    {
        if (! $lead->isDirty(['pipeline_stage_id', 'position'])) {
            return;
        }

        DB::transaction(function () use ($lead) {
            $originalStage = $lead->getOriginal('pipeline_stage_id');
            $originalPosition = $lead->getOriginal('position');

            $newStage = $lead->pipeline_stage_id;
            $newPosition = $lead->position;

            // STAGE CHANGE
            if ($originalStage !== $newStage) {
                if ($originalStage) {
                    Lead::where('pipeline_stage_id', $originalStage)
                        ->where('position', '>', $originalPosition)
                        ->decrement('position');
                }

                $max = (int) (Lead::where('pipeline_stage_id', $newStage)->max('position') ?? 0);
                $targetPos = $newPosition ? (int) $newPosition : ($max + 1);
                $targetPos = max(1, min($targetPos, $max + 1));

                Lead::where('pipeline_stage_id', $newStage)
                    ->where('position', '>=', $targetPos)
                    ->increment('position');

                $lead->position = $targetPos;

                return;
            }

            // SAME STAGE MOVE
            if ($originalPosition != $newPosition) {
                $max = (int) (Lead::where('pipeline_stage_id', $newStage)->max('position') ?? 1);
                $targetPos = max(1, min((int) $newPosition, $max));

                if ($targetPos > $originalPosition) {
                    Lead::where('pipeline_stage_id', $newStage)
                        ->where('id', '!=', $lead->id)
                        ->whereBetween('position', [$originalPosition + 1, $targetPos])
                        ->decrement('position');
                } else {
                    Lead::where('pipeline_stage_id', $newStage)
                        ->where('id', '!=', $lead->id)
                        ->whereBetween('position', [$targetPos, $originalPosition - 1])
                        ->increment('position');
                }

                $lead->position = $targetPos;
            }
        });
    }

    /**
     * Handle the Lead "created" event.
     */
    public function created(Lead $lead): void
    {
        $this->ensureLeadChatRooms($lead);
    }

    /**
     * Ensure chat rooms exist for the lead per team.
     */
    public function ensureLeadChatRooms(Lead $lead): void
    {
        $teams = collect();

        // 1. Teams attached to lead's project
        if ($lead->project_id) {
            /** @var Project|null $project */
            $project = $lead->project ?: Project::find($lead->project_id);
            if ($project) {
                $teams = $teams->merge($project->teams);
            }
        }

        // 2. Teams of assigned representative
        if ($lead->assigned_user_id) {
            /** @var User|null $assignedUser */
            $assignedUser = $lead->assignedUser ?: User::find($lead->assigned_user_id);
            if ($assignedUser) {
                $teams = $teams->merge($assignedUser->teams);
            }
        }

        $teams = $teams->unique('id');

        if ($teams->isNotEmpty()) {
            foreach ($teams as $team) {
                ChatRoom::firstOrCreateForLead($lead, $team);
            }
        } else {
            $allTeams = Team::all();
            if ($allTeams->isNotEmpty()) {
                foreach ($allTeams as $team) {
                    ChatRoom::firstOrCreateForLead($lead, $team);
                }
            } else {
                ChatRoom::firstOrCreateForLead($lead);
            }
        }
    }
}
