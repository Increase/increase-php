<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\AuthorizedOAuthApplication;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\Category;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\ChangedPassword;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\ChangedRole;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\CreatedGroup;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\CreatedGroupInvitation;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\CreatedOAuthConnection;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\CreatedProductionAPIKey;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\DeactivatedOAuthConnection;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\DeletedProductionAPIKey;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\DisabledAPITransferApprovals;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\DisabledDashboardTransferApprovals;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\DisabledMultifactor;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\EnabledAPITransferApprovals;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\EnabledDashboardTransferApprovals;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\EnabledMultifactor;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\JoinedGroup;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\LeftGroup;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\RemovedUser;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\TransferredGroupOwnership;
use Increase\SecurityAuditLogs\SecurityAuditLog\Action\UpdatedProductionAPIKeyAllowedIPAddresses;

/**
 * Details about the activity. The type of activity is identified by `category`.
 *
 * @phpstan-import-type AuthorizedOAuthApplicationShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\AuthorizedOAuthApplication
 * @phpstan-import-type ChangedPasswordShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\ChangedPassword
 * @phpstan-import-type ChangedRoleShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\ChangedRole
 * @phpstan-import-type CreatedGroupShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\CreatedGroup
 * @phpstan-import-type CreatedGroupInvitationShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\CreatedGroupInvitation
 * @phpstan-import-type CreatedOAuthConnectionShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\CreatedOAuthConnection
 * @phpstan-import-type CreatedProductionAPIKeyShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\CreatedProductionAPIKey
 * @phpstan-import-type DeactivatedOAuthConnectionShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\DeactivatedOAuthConnection
 * @phpstan-import-type DeletedProductionAPIKeyShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\DeletedProductionAPIKey
 * @phpstan-import-type DisabledAPITransferApprovalsShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\DisabledAPITransferApprovals
 * @phpstan-import-type DisabledDashboardTransferApprovalsShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\DisabledDashboardTransferApprovals
 * @phpstan-import-type DisabledMultifactorShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\DisabledMultifactor
 * @phpstan-import-type EnabledAPITransferApprovalsShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\EnabledAPITransferApprovals
 * @phpstan-import-type EnabledDashboardTransferApprovalsShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\EnabledDashboardTransferApprovals
 * @phpstan-import-type EnabledMultifactorShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\EnabledMultifactor
 * @phpstan-import-type JoinedGroupShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\JoinedGroup
 * @phpstan-import-type LeftGroupShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\LeftGroup
 * @phpstan-import-type RemovedUserShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\RemovedUser
 * @phpstan-import-type TransferredGroupOwnershipShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\TransferredGroupOwnership
 * @phpstan-import-type UpdatedProductionAPIKeyAllowedIPAddressesShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Action\UpdatedProductionAPIKeyAllowedIPAddresses
 *
 * @phpstan-type ActionShape = array{
 *   authorizedOAuthApplication: null|AuthorizedOAuthApplication|AuthorizedOAuthApplicationShape,
 *   category: Category|value-of<Category>,
 *   changedPassword: null|ChangedPassword|ChangedPasswordShape,
 *   changedRole: null|ChangedRole|ChangedRoleShape,
 *   createdGroup: null|CreatedGroup|CreatedGroupShape,
 *   createdGroupInvitation: null|CreatedGroupInvitation|CreatedGroupInvitationShape,
 *   createdOAuthConnection: null|CreatedOAuthConnection|CreatedOAuthConnectionShape,
 *   createdProductionAPIKey: null|CreatedProductionAPIKey|CreatedProductionAPIKeyShape,
 *   deactivatedOAuthConnection: null|DeactivatedOAuthConnection|DeactivatedOAuthConnectionShape,
 *   deletedProductionAPIKey: null|DeletedProductionAPIKey|DeletedProductionAPIKeyShape,
 *   disabledAPITransferApprovals: null|DisabledAPITransferApprovals|DisabledAPITransferApprovalsShape,
 *   disabledDashboardTransferApprovals: null|DisabledDashboardTransferApprovals|DisabledDashboardTransferApprovalsShape,
 *   disabledMultifactor: null|DisabledMultifactor|DisabledMultifactorShape,
 *   enabledAPITransferApprovals: null|EnabledAPITransferApprovals|EnabledAPITransferApprovalsShape,
 *   enabledDashboardTransferApprovals: null|EnabledDashboardTransferApprovals|EnabledDashboardTransferApprovalsShape,
 *   enabledMultifactor: null|EnabledMultifactor|EnabledMultifactorShape,
 *   joinedGroup: null|JoinedGroup|JoinedGroupShape,
 *   leftGroup: null|LeftGroup|LeftGroupShape,
 *   removedUser: null|RemovedUser|RemovedUserShape,
 *   transferredGroupOwnership: null|TransferredGroupOwnership|TransferredGroupOwnershipShape,
 *   updatedProductionAPIKeyAllowedIPAddresses: null|UpdatedProductionAPIKeyAllowedIPAddresses|UpdatedProductionAPIKeyAllowedIPAddressesShape,
 * }
 */
final class Action implements BaseModel
{
    /** @use SdkModel<ActionShape> */
    use SdkModel;

    /**
     * Extra details about an `authorized_oauth_application` event, present if and only if the category is `authorized_oauth_application`.
     */
    #[Required('authorized_oauth_application')]
    public ?AuthorizedOAuthApplication $authorizedOAuthApplication;

    /**
     * The type of activity.
     *
     * @var value-of<Category> $category
     */
    #[Required(enum: Category::class)]
    public string $category;

    /**
     * Extra details about a `changed_password` event, present if and only if the category is `changed_password`.
     */
    #[Required('changed_password')]
    public ?ChangedPassword $changedPassword;

    /**
     * Extra details about a `changed_role` event, present if and only if the category is `changed_role`.
     */
    #[Required('changed_role')]
    public ?ChangedRole $changedRole;

    /**
     * Extra details about a `created_group` event, present if and only if the category is `created_group`.
     */
    #[Required('created_group')]
    public ?CreatedGroup $createdGroup;

    /**
     * Extra details about a `created_group_invitation` event, present if and only if the category is `created_group_invitation`.
     */
    #[Required('created_group_invitation')]
    public ?CreatedGroupInvitation $createdGroupInvitation;

    /**
     * Extra details about a `created_oauth_connection` event, present if and only if the category is `created_oauth_connection`.
     */
    #[Required('created_oauth_connection')]
    public ?CreatedOAuthConnection $createdOAuthConnection;

    /**
     * Extra details about a `created_production_api_key` event, present if and only if the category is `created_production_api_key`.
     */
    #[Required('created_production_api_key')]
    public ?CreatedProductionAPIKey $createdProductionAPIKey;

    /**
     * Extra details about a `deactivated_oauth_connection` event, present if and only if the category is `deactivated_oauth_connection`.
     */
    #[Required('deactivated_oauth_connection')]
    public ?DeactivatedOAuthConnection $deactivatedOAuthConnection;

    /**
     * Extra details about a `deleted_production_api_key` event, present if and only if the category is `deleted_production_api_key`.
     */
    #[Required('deleted_production_api_key')]
    public ?DeletedProductionAPIKey $deletedProductionAPIKey;

    /**
     * Extra details about a `disabled_api_transfer_approvals` event, present if and only if the category is `disabled_api_transfer_approvals`.
     */
    #[Required('disabled_api_transfer_approvals')]
    public ?DisabledAPITransferApprovals $disabledAPITransferApprovals;

    /**
     * Extra details about a `disabled_dashboard_transfer_approvals` event, present if and only if the category is `disabled_dashboard_transfer_approvals`.
     */
    #[Required('disabled_dashboard_transfer_approvals')]
    public ?DisabledDashboardTransferApprovals $disabledDashboardTransferApprovals;

    /**
     * Extra details about a `disabled_multifactor` event, present if and only if the category is `disabled_multifactor`.
     */
    #[Required('disabled_multifactor')]
    public ?DisabledMultifactor $disabledMultifactor;

    /**
     * Extra details about an `enabled_api_transfer_approvals` event, present if and only if the category is `enabled_api_transfer_approvals`.
     */
    #[Required('enabled_api_transfer_approvals')]
    public ?EnabledAPITransferApprovals $enabledAPITransferApprovals;

    /**
     * Extra details about an `enabled_dashboard_transfer_approvals` event, present if and only if the category is `enabled_dashboard_transfer_approvals`.
     */
    #[Required('enabled_dashboard_transfer_approvals')]
    public ?EnabledDashboardTransferApprovals $enabledDashboardTransferApprovals;

    /**
     * Extra details about an `enabled_multifactor` event, present if and only if the category is `enabled_multifactor`.
     */
    #[Required('enabled_multifactor')]
    public ?EnabledMultifactor $enabledMultifactor;

    /**
     * Extra details about a `joined_group` event, present if and only if the category is `joined_group`.
     */
    #[Required('joined_group')]
    public ?JoinedGroup $joinedGroup;

    /**
     * Extra details about a `left_group` event, present if and only if the category is `left_group`.
     */
    #[Required('left_group')]
    public ?LeftGroup $leftGroup;

    /**
     * Extra details about a `removed_user` event, present if and only if the category is `removed_user`.
     */
    #[Required('removed_user')]
    public ?RemovedUser $removedUser;

    /**
     * Extra details about a `transferred_group_ownership` event, present if and only if the category is `transferred_group_ownership`.
     */
    #[Required('transferred_group_ownership')]
    public ?TransferredGroupOwnership $transferredGroupOwnership;

    /**
     * Extra details about an `updated_production_api_key_allowed_ip_addresses` event, present if and only if the category is `updated_production_api_key_allowed_ip_addresses`.
     */
    #[Required('updated_production_api_key_allowed_ip_addresses')]
    public ?UpdatedProductionAPIKeyAllowedIPAddresses $updatedProductionAPIKeyAllowedIPAddresses;

    /**
     * `new Action()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Action::with(
     *   authorizedOAuthApplication: ...,
     *   category: ...,
     *   changedPassword: ...,
     *   changedRole: ...,
     *   createdGroup: ...,
     *   createdGroupInvitation: ...,
     *   createdOAuthConnection: ...,
     *   createdProductionAPIKey: ...,
     *   deactivatedOAuthConnection: ...,
     *   deletedProductionAPIKey: ...,
     *   disabledAPITransferApprovals: ...,
     *   disabledDashboardTransferApprovals: ...,
     *   disabledMultifactor: ...,
     *   enabledAPITransferApprovals: ...,
     *   enabledDashboardTransferApprovals: ...,
     *   enabledMultifactor: ...,
     *   joinedGroup: ...,
     *   leftGroup: ...,
     *   removedUser: ...,
     *   transferredGroupOwnership: ...,
     *   updatedProductionAPIKeyAllowedIPAddresses: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Action)
     *   ->withAuthorizedOAuthApplication(...)
     *   ->withCategory(...)
     *   ->withChangedPassword(...)
     *   ->withChangedRole(...)
     *   ->withCreatedGroup(...)
     *   ->withCreatedGroupInvitation(...)
     *   ->withCreatedOAuthConnection(...)
     *   ->withCreatedProductionAPIKey(...)
     *   ->withDeactivatedOAuthConnection(...)
     *   ->withDeletedProductionAPIKey(...)
     *   ->withDisabledAPITransferApprovals(...)
     *   ->withDisabledDashboardTransferApprovals(...)
     *   ->withDisabledMultifactor(...)
     *   ->withEnabledAPITransferApprovals(...)
     *   ->withEnabledDashboardTransferApprovals(...)
     *   ->withEnabledMultifactor(...)
     *   ->withJoinedGroup(...)
     *   ->withLeftGroup(...)
     *   ->withRemovedUser(...)
     *   ->withTransferredGroupOwnership(...)
     *   ->withUpdatedProductionAPIKeyAllowedIPAddresses(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param AuthorizedOAuthApplication|AuthorizedOAuthApplicationShape|null $authorizedOAuthApplication
     * @param Category|value-of<Category> $category
     * @param ChangedPassword|ChangedPasswordShape|null $changedPassword
     * @param ChangedRole|ChangedRoleShape|null $changedRole
     * @param CreatedGroup|CreatedGroupShape|null $createdGroup
     * @param CreatedGroupInvitation|CreatedGroupInvitationShape|null $createdGroupInvitation
     * @param CreatedOAuthConnection|CreatedOAuthConnectionShape|null $createdOAuthConnection
     * @param CreatedProductionAPIKey|CreatedProductionAPIKeyShape|null $createdProductionAPIKey
     * @param DeactivatedOAuthConnection|DeactivatedOAuthConnectionShape|null $deactivatedOAuthConnection
     * @param DeletedProductionAPIKey|DeletedProductionAPIKeyShape|null $deletedProductionAPIKey
     * @param DisabledAPITransferApprovals|DisabledAPITransferApprovalsShape|null $disabledAPITransferApprovals
     * @param DisabledDashboardTransferApprovals|DisabledDashboardTransferApprovalsShape|null $disabledDashboardTransferApprovals
     * @param DisabledMultifactor|DisabledMultifactorShape|null $disabledMultifactor
     * @param EnabledAPITransferApprovals|EnabledAPITransferApprovalsShape|null $enabledAPITransferApprovals
     * @param EnabledDashboardTransferApprovals|EnabledDashboardTransferApprovalsShape|null $enabledDashboardTransferApprovals
     * @param EnabledMultifactor|EnabledMultifactorShape|null $enabledMultifactor
     * @param JoinedGroup|JoinedGroupShape|null $joinedGroup
     * @param LeftGroup|LeftGroupShape|null $leftGroup
     * @param RemovedUser|RemovedUserShape|null $removedUser
     * @param TransferredGroupOwnership|TransferredGroupOwnershipShape|null $transferredGroupOwnership
     * @param UpdatedProductionAPIKeyAllowedIPAddresses|UpdatedProductionAPIKeyAllowedIPAddressesShape|null $updatedProductionAPIKeyAllowedIPAddresses
     */
    public static function with(
        AuthorizedOAuthApplication|array|null $authorizedOAuthApplication,
        Category|string $category,
        ChangedPassword|array|null $changedPassword,
        ChangedRole|array|null $changedRole,
        CreatedGroup|array|null $createdGroup,
        CreatedGroupInvitation|array|null $createdGroupInvitation,
        CreatedOAuthConnection|array|null $createdOAuthConnection,
        CreatedProductionAPIKey|array|null $createdProductionAPIKey,
        DeactivatedOAuthConnection|array|null $deactivatedOAuthConnection,
        DeletedProductionAPIKey|array|null $deletedProductionAPIKey,
        DisabledAPITransferApprovals|array|null $disabledAPITransferApprovals,
        DisabledDashboardTransferApprovals|array|null $disabledDashboardTransferApprovals,
        DisabledMultifactor|array|null $disabledMultifactor,
        EnabledAPITransferApprovals|array|null $enabledAPITransferApprovals,
        EnabledDashboardTransferApprovals|array|null $enabledDashboardTransferApprovals,
        EnabledMultifactor|array|null $enabledMultifactor,
        JoinedGroup|array|null $joinedGroup,
        LeftGroup|array|null $leftGroup,
        RemovedUser|array|null $removedUser,
        TransferredGroupOwnership|array|null $transferredGroupOwnership,
        UpdatedProductionAPIKeyAllowedIPAddresses|array|null $updatedProductionAPIKeyAllowedIPAddresses,
    ): self {
        $self = new self;

        $self['authorizedOAuthApplication'] = $authorizedOAuthApplication;
        $self['category'] = $category;
        $self['changedPassword'] = $changedPassword;
        $self['changedRole'] = $changedRole;
        $self['createdGroup'] = $createdGroup;
        $self['createdGroupInvitation'] = $createdGroupInvitation;
        $self['createdOAuthConnection'] = $createdOAuthConnection;
        $self['createdProductionAPIKey'] = $createdProductionAPIKey;
        $self['deactivatedOAuthConnection'] = $deactivatedOAuthConnection;
        $self['deletedProductionAPIKey'] = $deletedProductionAPIKey;
        $self['disabledAPITransferApprovals'] = $disabledAPITransferApprovals;
        $self['disabledDashboardTransferApprovals'] = $disabledDashboardTransferApprovals;
        $self['disabledMultifactor'] = $disabledMultifactor;
        $self['enabledAPITransferApprovals'] = $enabledAPITransferApprovals;
        $self['enabledDashboardTransferApprovals'] = $enabledDashboardTransferApprovals;
        $self['enabledMultifactor'] = $enabledMultifactor;
        $self['joinedGroup'] = $joinedGroup;
        $self['leftGroup'] = $leftGroup;
        $self['removedUser'] = $removedUser;
        $self['transferredGroupOwnership'] = $transferredGroupOwnership;
        $self['updatedProductionAPIKeyAllowedIPAddresses'] = $updatedProductionAPIKeyAllowedIPAddresses;

        return $self;
    }

    /**
     * Extra details about an `authorized_oauth_application` event, present if and only if the category is `authorized_oauth_application`.
     *
     * @param AuthorizedOAuthApplication|AuthorizedOAuthApplicationShape|null $authorizedOAuthApplication
     */
    public function withAuthorizedOAuthApplication(
        AuthorizedOAuthApplication|array|null $authorizedOAuthApplication
    ): self {
        $self = clone $this;
        $self['authorizedOAuthApplication'] = $authorizedOAuthApplication;

        return $self;
    }

    /**
     * The type of activity.
     *
     * @param Category|value-of<Category> $category
     */
    public function withCategory(Category|string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * Extra details about a `changed_password` event, present if and only if the category is `changed_password`.
     *
     * @param ChangedPassword|ChangedPasswordShape|null $changedPassword
     */
    public function withChangedPassword(
        ChangedPassword|array|null $changedPassword
    ): self {
        $self = clone $this;
        $self['changedPassword'] = $changedPassword;

        return $self;
    }

    /**
     * Extra details about a `changed_role` event, present if and only if the category is `changed_role`.
     *
     * @param ChangedRole|ChangedRoleShape|null $changedRole
     */
    public function withChangedRole(ChangedRole|array|null $changedRole): self
    {
        $self = clone $this;
        $self['changedRole'] = $changedRole;

        return $self;
    }

    /**
     * Extra details about a `created_group` event, present if and only if the category is `created_group`.
     *
     * @param CreatedGroup|CreatedGroupShape|null $createdGroup
     */
    public function withCreatedGroup(
        CreatedGroup|array|null $createdGroup
    ): self {
        $self = clone $this;
        $self['createdGroup'] = $createdGroup;

        return $self;
    }

    /**
     * Extra details about a `created_group_invitation` event, present if and only if the category is `created_group_invitation`.
     *
     * @param CreatedGroupInvitation|CreatedGroupInvitationShape|null $createdGroupInvitation
     */
    public function withCreatedGroupInvitation(
        CreatedGroupInvitation|array|null $createdGroupInvitation
    ): self {
        $self = clone $this;
        $self['createdGroupInvitation'] = $createdGroupInvitation;

        return $self;
    }

    /**
     * Extra details about a `created_oauth_connection` event, present if and only if the category is `created_oauth_connection`.
     *
     * @param CreatedOAuthConnection|CreatedOAuthConnectionShape|null $createdOAuthConnection
     */
    public function withCreatedOAuthConnection(
        CreatedOAuthConnection|array|null $createdOAuthConnection
    ): self {
        $self = clone $this;
        $self['createdOAuthConnection'] = $createdOAuthConnection;

        return $self;
    }

    /**
     * Extra details about a `created_production_api_key` event, present if and only if the category is `created_production_api_key`.
     *
     * @param CreatedProductionAPIKey|CreatedProductionAPIKeyShape|null $createdProductionAPIKey
     */
    public function withCreatedProductionAPIKey(
        CreatedProductionAPIKey|array|null $createdProductionAPIKey
    ): self {
        $self = clone $this;
        $self['createdProductionAPIKey'] = $createdProductionAPIKey;

        return $self;
    }

    /**
     * Extra details about a `deactivated_oauth_connection` event, present if and only if the category is `deactivated_oauth_connection`.
     *
     * @param DeactivatedOAuthConnection|DeactivatedOAuthConnectionShape|null $deactivatedOAuthConnection
     */
    public function withDeactivatedOAuthConnection(
        DeactivatedOAuthConnection|array|null $deactivatedOAuthConnection
    ): self {
        $self = clone $this;
        $self['deactivatedOAuthConnection'] = $deactivatedOAuthConnection;

        return $self;
    }

    /**
     * Extra details about a `deleted_production_api_key` event, present if and only if the category is `deleted_production_api_key`.
     *
     * @param DeletedProductionAPIKey|DeletedProductionAPIKeyShape|null $deletedProductionAPIKey
     */
    public function withDeletedProductionAPIKey(
        DeletedProductionAPIKey|array|null $deletedProductionAPIKey
    ): self {
        $self = clone $this;
        $self['deletedProductionAPIKey'] = $deletedProductionAPIKey;

        return $self;
    }

    /**
     * Extra details about a `disabled_api_transfer_approvals` event, present if and only if the category is `disabled_api_transfer_approvals`.
     *
     * @param DisabledAPITransferApprovals|DisabledAPITransferApprovalsShape|null $disabledAPITransferApprovals
     */
    public function withDisabledAPITransferApprovals(
        DisabledAPITransferApprovals|array|null $disabledAPITransferApprovals
    ): self {
        $self = clone $this;
        $self['disabledAPITransferApprovals'] = $disabledAPITransferApprovals;

        return $self;
    }

    /**
     * Extra details about a `disabled_dashboard_transfer_approvals` event, present if and only if the category is `disabled_dashboard_transfer_approvals`.
     *
     * @param DisabledDashboardTransferApprovals|DisabledDashboardTransferApprovalsShape|null $disabledDashboardTransferApprovals
     */
    public function withDisabledDashboardTransferApprovals(
        DisabledDashboardTransferApprovals|array|null $disabledDashboardTransferApprovals,
    ): self {
        $self = clone $this;
        $self['disabledDashboardTransferApprovals'] = $disabledDashboardTransferApprovals;

        return $self;
    }

    /**
     * Extra details about a `disabled_multifactor` event, present if and only if the category is `disabled_multifactor`.
     *
     * @param DisabledMultifactor|DisabledMultifactorShape|null $disabledMultifactor
     */
    public function withDisabledMultifactor(
        DisabledMultifactor|array|null $disabledMultifactor
    ): self {
        $self = clone $this;
        $self['disabledMultifactor'] = $disabledMultifactor;

        return $self;
    }

    /**
     * Extra details about an `enabled_api_transfer_approvals` event, present if and only if the category is `enabled_api_transfer_approvals`.
     *
     * @param EnabledAPITransferApprovals|EnabledAPITransferApprovalsShape|null $enabledAPITransferApprovals
     */
    public function withEnabledAPITransferApprovals(
        EnabledAPITransferApprovals|array|null $enabledAPITransferApprovals
    ): self {
        $self = clone $this;
        $self['enabledAPITransferApprovals'] = $enabledAPITransferApprovals;

        return $self;
    }

    /**
     * Extra details about an `enabled_dashboard_transfer_approvals` event, present if and only if the category is `enabled_dashboard_transfer_approvals`.
     *
     * @param EnabledDashboardTransferApprovals|EnabledDashboardTransferApprovalsShape|null $enabledDashboardTransferApprovals
     */
    public function withEnabledDashboardTransferApprovals(
        EnabledDashboardTransferApprovals|array|null $enabledDashboardTransferApprovals,
    ): self {
        $self = clone $this;
        $self['enabledDashboardTransferApprovals'] = $enabledDashboardTransferApprovals;

        return $self;
    }

    /**
     * Extra details about an `enabled_multifactor` event, present if and only if the category is `enabled_multifactor`.
     *
     * @param EnabledMultifactor|EnabledMultifactorShape|null $enabledMultifactor
     */
    public function withEnabledMultifactor(
        EnabledMultifactor|array|null $enabledMultifactor
    ): self {
        $self = clone $this;
        $self['enabledMultifactor'] = $enabledMultifactor;

        return $self;
    }

    /**
     * Extra details about a `joined_group` event, present if and only if the category is `joined_group`.
     *
     * @param JoinedGroup|JoinedGroupShape|null $joinedGroup
     */
    public function withJoinedGroup(JoinedGroup|array|null $joinedGroup): self
    {
        $self = clone $this;
        $self['joinedGroup'] = $joinedGroup;

        return $self;
    }

    /**
     * Extra details about a `left_group` event, present if and only if the category is `left_group`.
     *
     * @param LeftGroup|LeftGroupShape|null $leftGroup
     */
    public function withLeftGroup(LeftGroup|array|null $leftGroup): self
    {
        $self = clone $this;
        $self['leftGroup'] = $leftGroup;

        return $self;
    }

    /**
     * Extra details about a `removed_user` event, present if and only if the category is `removed_user`.
     *
     * @param RemovedUser|RemovedUserShape|null $removedUser
     */
    public function withRemovedUser(RemovedUser|array|null $removedUser): self
    {
        $self = clone $this;
        $self['removedUser'] = $removedUser;

        return $self;
    }

    /**
     * Extra details about a `transferred_group_ownership` event, present if and only if the category is `transferred_group_ownership`.
     *
     * @param TransferredGroupOwnership|TransferredGroupOwnershipShape|null $transferredGroupOwnership
     */
    public function withTransferredGroupOwnership(
        TransferredGroupOwnership|array|null $transferredGroupOwnership
    ): self {
        $self = clone $this;
        $self['transferredGroupOwnership'] = $transferredGroupOwnership;

        return $self;
    }

    /**
     * Extra details about an `updated_production_api_key_allowed_ip_addresses` event, present if and only if the category is `updated_production_api_key_allowed_ip_addresses`.
     *
     * @param UpdatedProductionAPIKeyAllowedIPAddresses|UpdatedProductionAPIKeyAllowedIPAddressesShape|null $updatedProductionAPIKeyAllowedIPAddresses
     */
    public function withUpdatedProductionAPIKeyAllowedIPAddresses(
        UpdatedProductionAPIKeyAllowedIPAddresses|array|null $updatedProductionAPIKeyAllowedIPAddresses,
    ): self {
        $self = clone $this;
        $self['updatedProductionAPIKeyAllowedIPAddresses'] = $updatedProductionAPIKeyAllowedIPAddresses;

        return $self;
    }
}
