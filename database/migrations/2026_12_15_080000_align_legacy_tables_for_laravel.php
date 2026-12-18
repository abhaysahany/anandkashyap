<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Additive-only migration to align existing legacy tables with Laravel
     * (timestamps, soft deletes, remember_token, password hash length, indexes)
     * without altering or deleting any existing data.
     */
    public function up(): void
    {
        // 1. user_details (Admin users)
        if (Schema::hasTable('user_details')) {
            Schema::table('user_details', function (Blueprint $table) {
                $table->string('password', 255)->change();
                if (!Schema::hasColumn('user_details', 'remember_token')) {
                    $table->rememberToken()->after('password');
                }
                if (!Schema::hasColumn('user_details', 'created_at')) {
                    $table->timestamps();
                }
                if (!Schema::hasColumn('user_details', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        // 2. client_details (Clients)
        if (Schema::hasTable('client_details')) {
            Schema::table('client_details', function (Blueprint $table) {
                $table->string('password', 255)->change();
                if (!Schema::hasColumn('client_details', 'remember_token')) {
                    $table->rememberToken()->after('password');
                }
                if (!Schema::hasColumn('client_details', 'created_at')) {
                    $table->timestamps();
                }
                if (!Schema::hasColumn('client_details', 'deleted_at')) {
                    $table->softDeletes();
                }
                $table->index('mobile', 'idx_client_details_mobile');
            });
        }

        // 3. case_details
        if (Schema::hasTable('case_details')) {
            Schema::table('case_details', function (Blueprint $table) {
                if (!Schema::hasColumn('case_details', 'created_at')) {
                    $table->timestamps();
                }
                if (!Schema::hasColumn('case_details', 'deleted_at')) {
                    $table->softDeletes();
                }
                $table->index('client_mobile', 'idx_case_details_client_mobile');
                $table->index('case_no', 'idx_case_details_case_no');
                $table->index('case_status', 'idx_case_details_status');
            });
        }

        // 4. task_details
        if (Schema::hasTable('task_details')) {
            Schema::table('task_details', function (Blueprint $table) {
                if (!Schema::hasColumn('task_details', 'created_at')) {
                    $table->timestamps();
                }
                if (!Schema::hasColumn('task_details', 'deleted_at')) {
                    $table->softDeletes();
                }
                $table->index('client_mobile', 'idx_task_details_client_mobile');
                $table->index('case_no', 'idx_task_details_case_no');
                $table->index('due_date', 'idx_task_details_due_date');
                $table->index('status', 'idx_task_details_status');
            });
        }

        // 5. payment_details
        if (Schema::hasTable('payment_details')) {
            Schema::table('payment_details', function (Blueprint $table) {
                if (!Schema::hasColumn('payment_details', 'created_at')) {
                    $table->timestamps();
                }
                if (!Schema::hasColumn('payment_details', 'deleted_at')) {
                    $table->softDeletes();
                }
                $table->index('client_mobile', 'idx_payment_details_client_mobile');
                $table->index('receipt_no', 'idx_payment_details_receipt_no');
                $table->index('entry_type', 'idx_payment_details_entry_type');
            });
        }

        // 6. gallery
        if (Schema::hasTable('gallery')) {
            Schema::table('gallery', function (Blueprint $table) {
                if (!Schema::hasColumn('gallery', 'created_at')) {
                    $table->timestamps();
                }
                if (!Schema::hasColumn('gallery', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        // 7. contact_us
        if (Schema::hasTable('contact_us')) {
            Schema::table('contact_us', function (Blueprint $table) {
                $table->string('name', 100)->change();
                if (!Schema::hasColumn('contact_us', 'created_at')) {
                    $table->timestamps();
                }
                if (!Schema::hasColumn('contact_us', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        // 8. Master tables
        foreach (['case_type', 'case_stage', 'court_name', 'police_station', 'task_type'] as $masterTable) {
            if (Schema::hasTable($masterTable)) {
                Schema::table($masterTable, function (Blueprint $table) use ($masterTable) {
                    if (!Schema::hasColumn($masterTable, 'created_at')) {
                        $table->timestamps();
                    }
                });
            }
        }
    }

    public function down(): void
    {
        // Intentionally left non-destructive to protect legacy data.
    }
};
