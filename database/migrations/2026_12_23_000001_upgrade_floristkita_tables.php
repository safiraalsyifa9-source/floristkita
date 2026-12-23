<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Upgrade users
        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users', 'avatar')) {
                $t->string('avatar')->nullable()->after('address');
            }
            if (!Schema::hasColumn('users', 'bio')) {
                $t->text('bio')->nullable()->after('avatar');
            }
            if (!Schema::hasColumn('users', 'deleted_at')) {
                $t->softDeletes();
            }
        });

        // 2. Upgrade stores
        Schema::table('stores', function (Blueprint $t) {
            if (!Schema::hasColumn('stores', 'slug')) {
                $t->string('slug')->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('stores', 'city')) {
                $t->string('city', 100)->nullable()->after('address');
            }
            if (!Schema::hasColumn('stores', 'logo')) {
                $t->string('logo')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('stores', 'banner')) {
                $t->string('banner')->nullable()->after('logo');
            }
            if (!Schema::hasColumn('stores', 'is_active')) {
                $t->boolean('is_active')->default(true)->after('banner');
            }
            if (!Schema::hasColumn('stores', 'deleted_at')) {
                $t->softDeletes();
            }
        });

        // Backfill store slugs safely
        if (Schema::hasTable('stores')) {
            foreach (DB::table('stores')->whereNull('slug')->get() as $store) {
                $base = Str::slug($store->name) ?: 'toko';
                $slug = $base;
                $i = 1;
                while (DB::table('stores')->where('slug', $slug)->where('id', '!=', $store->id)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                DB::table('stores')->where('id', $store->id)->update(['slug' => $slug]);
            }
        }

        // 3. Upgrade categories
        Schema::table('categories', function (Blueprint $t) {
            if (!Schema::hasColumn('categories', 'icon')) {
                $t->string('icon', 60)->nullable()->after('description');
            }
            if (!Schema::hasColumn('categories', 'deleted_at')) {
                $t->softDeletes();
            }
        });

        // 4. Upgrade products
        Schema::table('products', function (Blueprint $t) {
            if (!Schema::hasColumn('products', 'sku')) {
                $t->string('sku', 50)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('products', 'is_featured')) {
                $t->boolean('is_featured')->default(false)->after('is_active');
            }
        });

        // 5. product_images
        if (!Schema::hasTable('product_images')) {
            Schema::create('product_images', function (Blueprint $t) {
                $t->id();
                $t->foreignId('product_id')->constrained()->cascadeOnDelete();
                $t->string('path');
                $t->unsignedInteger('sort_order')->default(0);
                $t->boolean('is_primary')->default(false);
                $t->timestamps();
            });
        }

        // 6. addresses
        if (!Schema::hasTable('addresses')) {
            Schema::create('addresses', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->string('label', 60)->default('Rumah');
                $t->string('recipient_name');
                $t->string('phone', 30);
                $t->string('city', 100)->nullable();
                $t->string('postal_code', 15)->nullable();
                $t->text('full_address');
                $t->boolean('is_default')->default(false);
                $t->timestamps();
                $t->softDeletes();
            });
        }

        // 7. wishlists
        if (!Schema::hasTable('wishlists')) {
            Schema::create('wishlists', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->foreignId('product_id')->constrained()->cascadeOnDelete();
                $t->timestamps();
                $t->unique(['user_id', 'product_id']);
            });
        }

        // 8. Upgrade orders
        Schema::table('orders', function (Blueprint $t) {
            if (!Schema::hasColumn('orders', 'address_id')) {
                $t->foreignId('address_id')->nullable()->after('store_id')->constrained('addresses')->nullOnDelete();
            }
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $t->unsignedBigInteger('subtotal')->default(0)->after('address_id');
            }
            if (!Schema::hasColumn('orders', 'shipping_cost')) {
                $t->unsignedBigInteger('shipping_cost')->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('orders', 'shipping_method')) {
                $t->string('shipping_method', 30)->default('reguler')->after('shipping_cost');
            }
            if (!Schema::hasColumn('orders', 'confirmed_at')) {
                $t->timestamp('confirmed_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'shipped_at')) {
                $t->timestamp('shipped_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'completed_at')) {
                $t->timestamp('completed_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'cancelled_at')) {
                $t->timestamp('cancelled_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'deleted_at')) {
                $t->softDeletes();
            }
        });

        // Allow longer status strings (e.g. 'menunggu_konfirmasi')
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY status VARCHAR(30) NOT NULL DEFAULT 'menunggu_pembayaran'");
            DB::statement("ALTER TABLE orders MODIFY payment_method VARCHAR(30) NOT NULL");
        }

        // Backfill subtotal and normalize legacy statuses
        DB::table('orders')->where('subtotal', 0)->update(['subtotal' => DB::raw('total')]);
        DB::table('orders')->where('status', 'menunggu')->where('payment_method', 'transfer')->update(['status' => 'menunggu_pembayaran']);
        DB::table('orders')->where('status', 'menunggu')->update(['status' => 'menunggu_konfirmasi']);
        DB::table('orders')->where('status', 'dikonfirmasi')->update(['status' => 'menunggu_konfirmasi']);

        // 9. Upgrade payments
        Schema::table('payments', function (Blueprint $t) {
            if (!Schema::hasColumn('payments', 'proof_image')) {
                $t->string('proof_image')->nullable()->after('amount');
            }
            if (!Schema::hasColumn('payments', 'reference_code')) {
                $t->string('reference_code', 100)->nullable()->after('proof_image');
            }
            if (!Schema::hasColumn('payments', 'gateway_provider')) {
                $t->string('gateway_provider', 50)->nullable()->after('reference_code');
            }
            if (!Schema::hasColumn('payments', 'gateway_snap_token')) {
                $t->string('gateway_snap_token')->nullable()->after('gateway_provider');
            }
            if (!Schema::hasColumn('payments', 'verified_by')) {
                $t->foreignId('verified_by')->nullable()->after('paid_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('payments', 'notes')) {
                $t->text('notes')->nullable()->after('verified_by');
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE payments MODIFY method VARCHAR(30) NOT NULL");
            DB::statement("ALTER TABLE payments MODIFY status VARCHAR(40) NOT NULL DEFAULT 'menunggu_pembayaran'");
        }

        // 10. Upgrade reviews
        Schema::table('reviews', function (Blueprint $t) {
            if (!Schema::hasColumn('reviews', 'is_hidden')) {
                $t->boolean('is_hidden')->default(false)->after('comment');
            }
        });

        // 11. post_categories
        if (!Schema::hasTable('post_categories')) {
            Schema::create('post_categories', function (Blueprint $t) {
                $t->id();
                $t->string('name')->unique();
                $t->string('slug')->unique();
                $t->text('description')->nullable();
                $t->string('icon', 60)->nullable();
                $t->timestamps();
                $t->softDeletes();
            });
        }

        // 12. posts, comments, likes (create cleanly & migrate data from legacy community_* tables if present)
        if (!Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->foreignId('post_category_id')->nullable()->constrained('post_categories')->nullOnDelete();
                $t->string('title');
                $t->string('slug')->nullable()->unique();
                $t->string('type', 40)->default('inspirasi');
                $t->text('body');
                $t->string('image')->nullable();
                $t->string('status', 20)->default('published');
                $t->unsignedInteger('views_count')->default(0);
                $t->timestamps();
                $t->softDeletes();
            });
        }

        if (!Schema::hasTable('comments')) {
            Schema::create('comments', function (Blueprint $t) {
                $t->id();
                $t->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->text('body');
                $t->boolean('is_hidden')->default(false);
                $t->timestamps();
                $t->softDeletes();
            });
        }

        if (!Schema::hasTable('likes')) {
            Schema::create('likes', function (Blueprint $t) {
                $t->id();
                $t->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->timestamps();
                $t->unique(['post_id', 'user_id']);
            });
        }

        // Migrate any existing data from community_posts/community_comments/community_likes
        if (Schema::hasTable('community_posts')) {
            $oldPosts = DB::table('community_posts')->orderBy('id')->get();
            $idMap = [];
            foreach ($oldPosts as $op) {
                $base = Str::slug($op->title) ?: 'postingan';
                $slug = $base;
                $i = 1;
                while (DB::table('posts')->where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $newId = DB::table('posts')->insertGetId([
                    'user_id' => $op->user_id,
                    'post_category_id' => null,
                    'title' => $op->title,
                    'slug' => $slug,
                    'type' => $op->type ?? 'inspirasi',
                    'body' => $op->body,
                    'image' => $op->image,
                    'status' => 'published',
                    'views_count' => 0,
                    'created_at' => $op->created_at,
                    'updated_at' => $op->updated_at,
                ]);
                $idMap[$op->id] = $newId;
            }

            if (Schema::hasTable('community_comments')) {
                foreach (DB::table('community_comments')->orderBy('id')->get() as $oc) {
                    if (isset($idMap[$oc->community_post_id])) {
                        DB::table('comments')->insert([
                            'post_id' => $idMap[$oc->community_post_id],
                            'user_id' => $oc->user_id,
                            'body' => $oc->body,
                            'is_hidden' => false,
                            'created_at' => $oc->created_at,
                            'updated_at' => $oc->updated_at,
                        ]);
                    }
                }
            }

            if (Schema::hasTable('community_likes')) {
                foreach (DB::table('community_likes')->orderBy('id')->get() as $ol) {
                    if (isset($idMap[$ol->community_post_id])) {
                        DB::table('likes')->insertOrIgnore([
                            'post_id' => $idMap[$ol->community_post_id],
                            'user_id' => $ol->user_id,
                            'created_at' => $ol->created_at,
                            'updated_at' => $ol->updated_at,
                        ]);
                    }
                }
            }

            Schema::dropIfExists('community_likes');
            Schema::dropIfExists('community_comments');
            Schema::dropIfExists('community_posts');
        }

        // 13. post_reports (moderasi laporan konten)
        if (!Schema::hasTable('post_reports')) {
            Schema::create('post_reports', function (Blueprint $t) {
                $t->id();
                $t->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->string('reason', 100);
                $t->text('description')->nullable();
                $t->string('status', 20)->default('pending');
                $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $t->text('admin_note')->nullable();
                $t->timestamp('reviewed_at')->nullable();
                $t->timestamps();
            });
        }

        // 14. notifications (Laravel database notification table)
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $t) {
                $t->uuid('id')->primary();
                $t->string('type');
                $t->morphs('notifiable');
                $t->text('data');
                $t->timestamp('read_at')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('post_reports');
        Schema::dropIfExists('likes');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('post_categories');
        Schema::dropIfExists('wishlists');

        Schema::table('reviews', function (Blueprint $t) {
            if (Schema::hasColumn('reviews', 'is_hidden')) {
                $t->dropColumn('is_hidden');
            }
        });

        Schema::table('payments', function (Blueprint $t) {
            foreach (['notes', 'verified_by', 'gateway_snap_token', 'gateway_provider', 'reference_code', 'proof_image'] as $col) {
                if (Schema::hasColumn('payments', $col)) {
                    if ($col === 'verified_by') {
                        $t->dropConstrainedForeignId('verified_by');
                    } else {
                        $t->dropColumn($col);
                    }
                }
            }
        });

        Schema::table('orders', function (Blueprint $t) {
            if (Schema::hasColumn('orders', 'address_id')) {
                $t->dropConstrainedForeignId('address_id');
            }
            foreach (['subtotal', 'shipping_cost', 'shipping_method', 'confirmed_at', 'shipped_at', 'completed_at', 'cancelled_at', 'deleted_at'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $t->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('addresses');
        Schema::dropIfExists('product_images');

        Schema::table('products', function (Blueprint $t) {
            foreach (['sku', 'is_featured'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $t->dropColumn($col);
                }
            }
        });

        Schema::table('categories', function (Blueprint $t) {
            foreach (['icon', 'deleted_at'] as $col) {
                if (Schema::hasColumn('categories', $col)) {
                    $t->dropColumn($col);
                }
            }
        });

        Schema::table('stores', function (Blueprint $t) {
            foreach (['slug', 'city', 'logo', 'banner', 'is_active', 'deleted_at'] as $col) {
                if (Schema::hasColumn('stores', $col)) {
                    $t->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $t) {
            foreach (['avatar', 'bio', 'deleted_at'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $t->dropColumn($col);
                }
            }
        });
    }
};
