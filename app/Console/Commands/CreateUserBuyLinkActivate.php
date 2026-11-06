<?php

namespace App\Console\Commands;

use App\Entities\Course;
use App\Entities\Product;
use App\Entities\ProductVariation;
use App\Entities\Rank;
use App\Entities\User;
use App\Entities\UserCourse;
use App\Entities\UserNode;
use App\Events\AddedToNetwork;
use App\Events\OrderCreated;
use App\Repositories\OrderRepositoryEloquent;
use App\Repositories\TransactionRepositoryEloquent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class CreateUserBuyLinkActivate extends Command
{
    protected $signature = 'dev:create-user-buy-link-activate
        {--referrer= : Sponsor ref_id (required)}
        {--product-id=29 : Product id to purchase}
        {--parent-node-id= : Tree node id to place the user under (default: referrer primary node)}
        {--position= : Placement position: 1=left, 2=right (auto-pick first empty if omitted)}
        {--fullname= : New user full name}
        {--mobile= : New user mobile (auto-generated if omitted)}
        {--email= : New user email (auto-generated if omitted)}
        {--password=123456 : Login password}
        {--grant-bv=0 : BV to grant before purchase (0 = product BV + 90 for 3 activations)}
        {--nodes=3 : Number of nodes to activate}
        {--dry-run : Preview only, do not write}
        {--skip-network : Skip linking user in tree}
        {--skip-activate : Skip node activation}';

    protected $description = 'Create a new user, buy product #29, link in binary tree, and activate nodes';

    public function handle(
        OrderRepositoryEloquent $orderRepository,
        TransactionRepositoryEloquent $transactionRepository
    ): int {
        $referrerRef = trim((string) $this->option('referrer'));
        if ($referrerRef === '') {
            $this->error('Option --referrer is required (sponsor ref_id).');
            return 1;
        }

        $referrer = User::where('ref_id', $referrerRef)->first();
        if (!$referrer) {
            $this->error("Referrer not found: {$referrerRef}");
            return 1;
        }

        if (!in_array((int) $referrer->type, [1, 3], true)) {
            $this->error('Referrer must be a binary user (type 1 or 3).');
            return 1;
        }

        $product = Product::find((int) $this->option('product-id'));
        if (!$product) {
            $this->error('Product not found.');
            return 1;
        }

        $variation = ProductVariation::where('product_id', $product->id)->first();
        if (!$variation) {
            $this->error('Product has no variation.');
            return 1;
        }

        $parentNode = $this->resolveParentNode($referrer);
        if (!$parentNode) {
            return 1;
        }

        $position = $this->resolvePosition($parentNode);
        if (!$position) {
            return 1;
        }

        $productBv = (float) $product->product_bv;
        $activationBv = max(1, (int) $this->option('nodes')) * 30;
        $grantBv = (float) $this->option('grant-bv');
        if ($grantBv <= 0) {
            $grantBv = $productBv + $activationBv;
        }

        $refId = gen_ref_id();
        $fullname = trim((string) $this->option('fullname')) ?: 'Test User ' . $refId;
        $mobile = trim((string) $this->option('mobile')) ?: ('01' . random_int(100000000, 999999999));
        $email = trim((string) $this->option('email')) ?: ($refId . '@script.local');
        $password = (string) $this->option('password');
        $nationalId = '9' . str_pad((string) random_int(0, 999999999999), 13, '0', STR_PAD_LEFT);

        while (User::where('email', $email)->where('type', 1)->exists()) {
            $refId = gen_ref_id();
            $email = $refId . '@script.local';
        }

        while (User::where('national_id', $nationalId)->exists()) {
            $nationalId = '9' . str_pad((string) random_int(0, 999999999999), 13, '0', STR_PAD_LEFT);
        }

        $this->table(['Step', 'Value'], [
            ['Referrer', "{$referrer->fullname} [{$referrer->ref_id}]"],
            ['Parent node', "#{$parentNode->id} ({$parentNode->user->ref_id}:00{$parentNode->name})"],
            ['Position', $position === 1 ? 'Left (1)' : 'Right (2)'],
            ['Product', "#{$product->id} (bv={$productBv}, price={$product->product_price})"],
            ['New ref_id', $refId],
            ['Email', $email],
            ['Grant BV', $grantBv],
            ['Activate nodes', (int) $this->option('nodes')],
        ]);

        if ($this->option('dry-run')) {
            $this->warn('Dry run — no changes written.');
            return 0;
        }

        $result = DB::transaction(function () use (
            $referrer,
            $parentNode,
            $position,
            $product,
            $variation,
            $orderRepository,
            $transactionRepository,
            $refId,
            $fullname,
            $mobile,
            $email,
            $nationalId,
            $password,
            $grantBv,
            $productBv,
            $activationBv
        ) {
            $user = User::create([
                'ref_id' => $refId,
                'fullname' => $fullname,
                'email' => $email,
                'mobile' => $mobile,
                'password' => bcrypt($password),
                'password_text' => $password,
                'referrer_id' => $referrer->id,
                'type' => 1,
                'country_id' => $referrer->country_id ?: 59,
                'city_id' => $referrer->city_id ?: 3929,
                'address' => 'Script generated user',
                'gender' => 1,
                'national_id' => $nationalId,
                'heir_name' => $fullname,
                'heir_relationship' => $referrer->heir_relationship ?: 1,
                'team_id' => $referrer->team_id ?: 1,
            ]);

            $user->createBinaryNodes();

            $role = Role::find(5);
            if ($role) {
                $user->roles()->attach($role);
            }

            $baseRank = Rank::find(1);
            if ($baseRank) {
                $user->addRank($baseRank, true);
            }

            $transactionRepository->addTransaction(
                $user->id,
                0,
                0,
                $grantBv,
                6,
                'dev_script_bv_grant'
            );

            $items = collect([[
                'product' => $product,
                'variation' => $variation,
                'quantity' => 1,
                'price' => (float) $product->product_price,
                'bv' => $productBv,
            ]]);

            $order = $orderRepository->createUserOrder(
                $user,
                $items,
                $user->address,
                $user->country_id,
                $user->city_id,
                0,
                0,
                $user->mobile,
                $fullname,
                $user->mobile,
                '10-12'
            );

            $transactionRepository->addTransaction(
                $user->id,
                0,
                (float) $product->product_price,
                $productBv * -1,
                $user->getTransactionIdByKey('purchases'),
                $order->id
            );

            $requiredCourses = (int) ($product->has_course ?? 0);
            if ($requiredCourses > 0) {
                $courseIds = Course::where('status', 1)->orderBy('id')->limit($requiredCourses)->pluck('id');
                if ($courseIds->count() < $requiredCourses) {
                    $courseIds = Course::orderBy('id')->limit($requiredCourses)->pluck('id');
                }
                foreach ($courseIds as $courseId) {
                    UserCourse::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'course_id' => $courseId,
                        'status' => 0,
                    ]);
                }
            }

            OrderCreated::dispatch($order->fresh(['items']), $user, 1);

            $networkLinked = false;
            $activatedCount = 0;

            if (!$this->option('skip-network')) {
                $childNode = $user->fresh()->primaryNode;
                if (!$childNode || !$childNode->isRoot()) {
                    throw new \RuntimeException('New user primary node is missing or already placed in tree.');
                }

                $childNode->addToNetwork($parentNode, $position);

                $user->fresh()->orders()->get()->each(function ($userOrder) use ($user) {
                    event(new AddedToNetwork($userOrder, $user->fresh(), 1));
                });

                $addToNetworkType = $referrer->getTransactionIdByKey('added_to_network');
                $transactionRepository->addTransaction(
                    $referrer->id,
                    $user->id,
                    0,
                    0,
                    $addToNetworkType,
                    $childNode->id
                );

                $networkLinked = true;
            }

            if (!$this->option('skip-activate')) {
                $user = $user->fresh();
                $bvBalance = getTotalBV($user->id);

                if ($bvBalance < 30) {
                    throw new \RuntimeException("Not enough BV to activate (balance={$bvBalance}).");
                }

                $nodeCount = min(
                    (int) $this->option('nodes'),
                    (int) floor($bvBalance / 30)
                );

                $userNodes = $user->nodes;
                $activationId = $user->getTransactionIdByKey('activation');
                $activation = [
                    'cost' => 30,
                    'package' => 4,
                    'activation_id' => $activationId,
                ];

                if ($nodeCount === 3) {
                    foreach ($userNodes->where('active', 0)->whereIn('name', [1, 2, 3]) as $node) {
                        $activation['node'] = $node;
                        node_activate($user, $activation);
                        $activatedCount++;
                    }

                    foreach ($userNodes as $node) {
                        $node->recalculateBv();
                    }
                } else {
                    bulk_activate($user, $activation, $nodeCount, $userNodes);
                    $activatedCount = $nodeCount;
                }
            }

            return [
                'user' => $user->fresh(['primaryNode', 'nodes']),
                'order' => $order->fresh(),
                'network_linked' => $networkLinked,
                'activated_count' => $activatedCount,
                'bv_remaining' => getTotalBV($user->id),
            ];
        });

        $user = $result['user'];

        $this->info('User created successfully.');
        $this->table(['Field', 'Value'], [
            ['User ID', $user->id],
            ['Ref ID', $user->ref_id],
            ['Password', $password],
            ['Order ID', $result['order']->id],
            ['Linked in tree', $result['network_linked'] ? 'yes' : 'no'],
            ['Nodes activated', $result['activated_count']],
            ['BV remaining', $result['bv_remaining']],
            ['Primary node active', optional($user->primaryNode)->active],
        ]);

        return 0;
    }

    protected function resolveParentNode(User $referrer): ?UserNode
    {
        $parentNodeId = $this->option('parent-node-id');

        if ($parentNodeId) {
            $node = UserNode::with('user')->find((int) $parentNodeId);
            if (!$node) {
                $this->error("Parent node not found: #{$parentNodeId}");
                return null;
            }
            return $node;
        }

        $primary = $referrer->primaryNode;
        if (!$primary) {
            $this->error("Referrer has no primary node.");
            return null;
        }

        return $primary;
    }

    protected function resolvePosition(UserNode $parentNode): ?int
    {
        $position = $this->option('position');

        if ($position !== null && $position !== '') {
            $position = (int) $position;
            if (!in_array($position, [1, 2], true)) {
                $this->error('Position must be 1 (left) or 2 (right).');
                return null;
            }
            if (!$parentNode->positionIsEmpty($position)) {
                $this->error("Position {$position} under node #{$parentNode->id} is not empty.");
                return null;
            }
            return $position;
        }

        foreach ([1, 2] as $candidate) {
            if ($parentNode->positionIsEmpty($candidate)) {
                $this->line("Auto-selected position: {$candidate}");
                return $candidate;
            }
        }

        $this->error("No empty position under node #{$parentNode->id}. Use --parent-node-id with another node.");
        return null;
    }
}
