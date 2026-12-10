# Changelog

Notable changes to `fapost/foundation`. Versions follow [Semantic Versioning](https://semver.org/); while the
major version is `0`, a minor release may break what is marked `@experimental`, and says so here. Releases
before 0.14.0 are described by their tags on GitHub.

## 0.53.0

### Added

- `Tenancy\Contracts\TenantDataExportInterface` (`@experimental`): `pageUrl($tenantId)` gives the absolute URL of the
  page on the tenant's own host where its administrators request and download an export of the workspace's data, or
  `null` when the installation offers none. Implemented by Core. Only the page: no way to start, list or download an
  export through the contract, and never a link to the file. A package that links to it treats a missing interface,
  binding or an exception as "no export offered".

## 0.52.0

### Added

- `Messaging\ButtonAction::OpenUrl` (`open_url`) and `ButtonAction::OpenWebApp` (`open_web_app`), experimental: a
  button that opens an address in a browser, or as a web app inside the messenger (a Telegram Mini App). A press
  reports nothing to the bot. Existing cases are unchanged; code that matches every case of the enum needs branches
  for the new ones.
- `Messaging\Button::$url` (experimental): the absolute `https` address a URL or web-app button opens, last in the
  constructor and `null` by default, so existing calls are unchanged. It is required for, and only for, those two
  actions; a missing, non-`https` or host-less URL, or a URL on any other action, throws `InvalidArgumentException`.
  The URL is a field of its own: a payload stays reserved to callback buttons. A `Button` serialized by an earlier
  version unserializes with a `null` URL.
- `Messaging\ButtonAction::isInline()` and `ButtonAction::opensUrl()`, and `Messaging\ButtonSet::isInline()`
  (experimental): whether buttons are drawn under the message (callback, URL and web-app buttons) or in place of the
  user's keyboard (reply, contact and location buttons), and whether a button carries a URL.
- `Messaging\ChannelCapability::WebAppButtons` (`web_app_buttons`, experimental): the channel shows an `OpenWebApp`
  button.

### Changed

- `Messaging\ButtonSet` now groups actions by placement: callback, URL and web-app buttons may share a set, and
  reply, contact and location buttons may share a set, but the two groups never mix. Sets valid before stay valid.
- `ButtonSet::expectsCallback()` says whether the set holds any callback button. For every set valid before 0.52 the
  answer is unchanged, but a set of URL or web-app buttons alone is inline without expecting a callback: a connector
  that chose inline versus keyboard markup by `expectsCallback()` must switch to `isInline()`.

## 0.51.1

### Changed

- `Messaging\DeliveryReceipt` and `Messaging\DeliveryReceiptStatus` carry the `@experimental` tag, and
  `DeliveryReceipt` says its provider message id must be unique within the channel: a provider that numbers messages
  per chat composes `<chat>:<message>` in its sender and its receipts alike. Documentation only.

## 0.51.0

### Added

- `Messaging\DeliveryReceiptStatus` (experimental): what a provider reports about an outbound message — `Sent`,
  `Delivered`, `Read` or `Failed`.
- `Messaging\DeliveryReceipt` (experimental): one provider report, a `providerMessageId` (the id the connector's sender
  returned in `DeliveryResult::$providerMessageId`) and a `DeliveryReceiptStatus`. An empty or whitespace id throws
  `InvalidArgumentException`.
- `Channel\ReportsDeliveryReceiptsInterface` (experimental): an optional interface a `ChannelInboundAdapterInterface`
  may also implement — `deliveryReceipts(array $payload): array` returns the `DeliveryReceipt`s a webhook body carries,
  so Core can update the delivery status of the outbound message. An older Core that does not know the interface
  ignores it.

## 0.50.0

### Added

- `Flow\Commands\CommandActionTypeInterface` (experimental): a kind of action a global chat command takes, next to
  Core's built-in `terminate_session`, `start_flow` and `send_message` — its `type()` (`<id>.<snake_case>`, at most 64
  characters), `label()`, `configSchema()`, `validateConfig()` (a list of `Flow\DTO\NodeConfigIssue`) and
  `handle(CommandContext, array $config): CommandOutcome`. Every method but `handle()` is pure.
- `Flow\Commands\SolutionCommandInterface` (experimental): a chat command a Solution brings ready-made — `command()`,
  the `actionType()` it takes (a type of the same Solution, or Core's `send_message` or `terminate_session`),
  `config()` and `label()`. Matched after the tenant's own commands and before Core's built-in ones.
- `Flow\Commands\CommandContext` and `Flow\Commands\CommandOutcome` (with `CommandOutcomeKind`; experimental): what a
  command type is given, and what it asks Core to do — reply, end the session, start a flow. A command runs before the
  session's lock, so a Solution never touches the session itself.
- `Contracts\CoreRegistrarInterface::registerCommandActionType()` and `registerCommand()` (experimental): new methods of
  the interface. Core is its only implementation, and a test double of the interface needs them too.
- Manifest fields `extra.fapost.command_types` and `extra.fapost.commands` (`SolutionManifest::$commandTypes` and
  `$commands`, last in the constructor and `[]` by default). A command is `/` and 1 to 32 lowercase letters, digits or
  underscores (`ManifestSchema::COMMAND_PATTERN`), none of `ManifestSchema::RESERVED_COMMANDS` (`/reset`, `/cancel`,
  `/start`); `ManifestSchema::COMMAND_TYPE_MAX_LENGTH` is 64.

## 0.49.0

### Added

- `DTO\IncomingMedia::$providerKind` (optional, default `null`): how the provider stores the incoming file, in its own
  vocabulary, as the connector would send it back by its id (Telegram: `photo`, `video`, `audio`, `voice` or
  `document`) — the vocabulary of `Media\DTO\UploadResult::$providerKind`. It is set per file, since one message may
  carry several files of different kinds. A connector whose uploader sends by file id fills it on the way in; Core
  stores it on the file's channel reference and no longer derives it from `IncomingMessageType`. Null when the provider
  has no such notion. A new last constructor argument: existing calls are unchanged.

## 0.48.0

### Added

- `Flow\DTO\NodeConfigIssue::$params` (experimental): the values the message is built from, such as `['max' => 3]`,
  as an optional last argument of the constructor, `error()` and `warning()`. A host that translates an issue by its
  code fills the translation in from them; the message stays complete and is shown as it is when no translation
  exists. Existing calls are unchanged.

## 0.47.0

### Added

- `Analytics\Contracts\BuilderModeUsageInterface` (experimental, implemented by Core): `usageFor($tenantId)` reports
  how many staff users of a tenant have the flow builder set to the tree and to the graph now
  (`Analytics\DTO\BuilderModeUsage`: `tree`, `graph` and their `total`). It counts the users the `staff` limit counts;
  one who never chose a mode is on the tree. Null for an unknown or Pending tenant. An operator package calls it outside
  any tenant context and caches the answer.
- `Analytics\Events\BuilderModeChanged` (experimental): dispatched by Core after a staff user switched the builder to
  the other mode, with the tenant id, the new and the previous mode (`'tree'|'graph'`) and the time; it names no user.

## 0.46.0

### Added

- `Flow\Contracts\TriggerTypeInterface` (experimental): a flow trigger type an extension adds next to Core's built-in
  ones — its `type()` (`<id>.<snake_case>`, at most 64 characters), `label()`, `configSchema()` (rendered by the
  builder), `validateConfig()` (a list of `Flow\DTO\NodeConfigIssue`, checked at publish), `matches($config,
  $payload)` and `payloadFields()`. Every method is pure. A run such a trigger starts has no contact.
- `Flow\Contracts\TriggerFirerInterface` (experimental, implemented by Core): `fire($tenantId, $type, $fireKey,
  $payload)` starts one run per active trigger of the type whose config matches, once per fire key while Core keeps
  that run, after the caller's transaction commits. The payload is at most `MAX_PAYLOAD_BYTES` (64 KB) of JSON.
- `Contracts\CoreRegistrarInterface::registerTriggerType()` (experimental): registers a trigger type by class. A new
  method of the interface: Core is its only implementation, and a test double of the interface needs it too.
- Manifest field `extra.fapost.triggers` (`SolutionManifest::$triggers`, last in the constructor and `[]` by default):
  the trigger types a Solution registers, each `<id>.` followed by a snake_case name, at most
  `ManifestSchema::TRIGGER_TYPE_MAX_LENGTH` (64) characters.

## 0.45.0

### Added

- `Auth\*` (experimental): one-time codes a flow's `auth_request` node sends to a contact to prove they own a phone
  number or an email address. `Contracts\OneTimeCodeSenderInterface` delivers one code over its channel
  (`Enums\OneTimeCodeChannel`: `sms`, `email`) and reports `DTO\OneTimeCodeDelivery`; Core implements it for email,
  and an SMS connector or an operator package implements it for its own channel. `Contracts\OneTimeCodeSenderRegistryInterface`
  (implemented by Core) takes a package's sender from its `boot()`; a registered sender replaces Core's default for
  the channel. Core generates the code and keeps only its keyed hash, counts the attempts and limits the sends.
- `DTO\OneTimeCodeMessage` keeps its code private: `json_encode()` leaves it out, `var_dump()` and `print_r()` show
  `***`, stack traces drop it (`#[SensitiveParameter]`), and `serialize()` throws a `LogicException`.

## 0.44.0

### Added

- `Flow\History\HistoryEventType::NodeCompleted` (`node_completed`, experimental): the engine finished running a node.
  Core writes it to `flow_session_history` with the node's status, handle, next node, duration and its masked and
  truncated input and output. Existing values are unchanged; code that matches every case of the enum needs a branch
  for the new one.
- `DTO\NodeExecutionResult::$trace` (experimental): an optional `array{input?, output?}`, last in the constructor and
  `[]` by default, so existing calls and the named constructors are unaffected. A handler puts there what the node
  received and produced, for the run's node trace only: Core masks and truncates it before writing and writes it
  nowhere else. Masking goes by key names and by the literals Core knows, so a handler never puts raw secrets there.

## 0.43.0

### Added

- `Credentials\*` (experimental): a tenant's saved credentials, read by the code that applies them.
  `Contracts\CredentialStoreInterface` (implemented by Core) lists them without values (`references()`,
  `DTO\CredentialReference`) and resolves one with its decrypted values for one call (`secret()`,
  `DTO\CredentialSecret`, `Exceptions\CredentialNotFoundException`), always in the current tenant.
  `Contracts\CredentialTypeInterface` declares a type's fields (`DTO\CredentialField`, `Enums\CredentialFieldKind`:
  `text`, `url`, `select`), and `Contracts\HttpCredentialTypeInterface` turns a credential into the headers and query
  parameters of an HTTP request, with the strings to mask in its response (`DTO\HttpAuthorization`,
  `Exceptions\CredentialUnavailableException`).
- `CredentialSecret` and `HttpAuthorization` keep their values private: `json_encode()` leaves them out, `var_dump()`
  and `print_r()` show `***`, stack traces drop them (`#[SensitiveParameter]`), and `serialize()` throws a
  `LogicException`. `var_export()`, an `(array)` cast and Symfony's VarDumper (`dump()`, `dd()`) still read them.
- `Flow\Call\CallRequest::$credential` (experimental): an optional `?CredentialSecret`, last in the constructor and
  `null` by default, so existing calls are unaffected. A request that holds a credential throws on `serialize()`; one
  without serializes as before.

## 0.42.0

### Added

- `Flow\Contracts\DeclaresContextRequirementInterface` and `Flow\Enums\NodeContextRequirement` (`contact`, `none`,
  `any`): a node handler states whether it needs the run's contact. Optional — a handler that does not implement it
  needs a contact, as before. Core refuses to publish a flow that starts without a contact (a schedule, a webhook or an
  API call) while it holds a node that needs one; a Solution's node that declares `none` or `any` can now be used
  there. Moved from Core, where the same declaration was internal.

### Changed

- **BREAKING:** `DTO\NodeExecutionContext::$contactId` and `$platform`, `Flow\Call\CallContext::$contactId` and
  `Flow\DTO\ExpressionContext::$contactId` are `?string`: `null` on a run without a contact, where they were `''`.
  Constructor calls are unaffected; readers are not. Code that passes one of them to a `string` parameter under
  `strict_types` gets a `TypeError` on a contactless run, and static analysis now reports it. A contactless run
  reaches only node handlers that declare `none` or `any`, and every action handler (`ActionHandlerInterface`) through
  the `call` node, which Core declares `any` — so an existing action handler gets `null` without opting in: check
  that it handles it.
- `ScopedStateReaderInterface`, `ContactWriterInterface` and `DataAccessorInterface` document the contactless run: the
  reader throws for `contact.*` and `module.*`, the writer throws, and an accessor is never asked.

## 0.41.0

### Added

- `Media\ReportsProviderKind`: a marker for a `ChannelMediaUploaderInterface` that fills `UploadResult::$providerKind`.
  Core drops a cached file id that has no kind for such an uploader and uploads again, so the kind gets stored; refs of
  an uploader without the marker are kept as they are.

## 0.40.0

### Added

- `Media\DTO\UploadResult::$providerKind` (optional, default `null`): what the provider says it stored, in its own
  vocabulary, for an uploader whose provider may answer with another kind than the one asked for (Telegram: `photo`,
  `video`, `audio`, `voice`, `document`). Existing constructor calls are unaffected.

## 0.39.0

### Added

- `Solution\Queue` (`@experimental`): the Solution job contract. `SolutionJob` is the base class of a Solution's
  queued work (implement `solution()` and `perform()`; scalar, null and backed-enum properties only), dispatched only
  through `SolutionQueueInterface::dispatch()`, whose timeout ceiling is `MAX_TIMEOUT_SECONDS`. Core implements the
  queue and `SolutionJobMiddlewareInterface`, the runtime gate (tenant, access mode, Solution state) that wraps every
  job. A refused dispatch throws `SolutionJobRejectedException`.

## 0.38.0

### Added

- Manifest schema 1, `extra.fapost.migrations` (optional, default `null`): the directory, relative to the package
  root, with the Solution's tenant migrations; applied per tenant, expand-only. Checked for shape only (no `..`, not
  the package root, trailing slash dropped). Read as `SolutionManifest::$migrations`.

### Deprecated

- `Lifecycle\AbstractSolutionServiceProvider::declareSolutionMigrations()` is deprecated, and stays a no-op: declare
  migrations in the manifest instead. Core never calls it, and refuses `CoreRegistrarInterface::registerMigrations()`
  for a Solution.

## 0.37.0

### Deprecated

- `Flow\Handlers\AbstractVersionedHandler::category()` is deprecated: its default, `Core`, is not a palette group
  and Core 0.36+ refuses a handler that keeps it. Override it and return a `Flow\Enums\NodeCategory` value, or your
  Solution id. It becomes abstract in 1.0.

## 0.36.0

### Added

- Manifest schema 1, `extra.fapost.nodes` (optional, default `[]`): the flow node types the Solution registers,
  a list of unique strings, each `<id>.<snake_case>`; checked like `actions`. Read as `SolutionManifest::$nodes`.
- Manifest schema 1, `extra.fapost.state` (optional, boolean, default `false`): `true` means the Solution owns
  the flow state namespace named exactly its id, writable only by its own node types. Read as
  `SolutionManifest::$state`.
- `Flow\Enums\NodeCategory` (`@experimental`): the builder palette groups of Core (`Conversation`, `Logic`, `Data`,
  `Contact`, `Integration`, `AI`), in palette order. A node handler's `category()` returns one of them or, for a
  Solution's node, the Solution's id. New cases may be added in a minor release.
- `Flow\Contracts\StateNamespacesInterface` (`@experimental`): read-only list of the state namespaces known at
  runtime (`all()`, `has()`, `ownerOf()`), built-in and Solution ones. Implemented by Core.
- `Flow\Contracts\NodeConfigValidatorInterface` (`@experimental`): optional companion of a `NodeHandlerInterface`;
  `validate(array $node)` returns `list<Flow\DTO\NodeConfigIssue>`. Core calls it when it validates a flow for
  publishing, after its generic checks; it must be pure. `NodeConfigIssue` (`code`, `message`, `field`,
  `severity`) has named constructors `error()` and `warning()`; severity is `Flow\Enums\NodeConfigIssueSeverity`.

### Changed

- `contact` and `call` are reserved Solution ids: they are state namespaces of the platform. This tightens
  schema 1; no published Solution uses either id.
- `NodeHandlerInterface::type()` and `category()` and `CoreRegistrarInterface::registerNodeHandler()` document the
  rules for a Solution's nodes (declared in `extra.fapost.nodes`, `<id>.` prefix, category from `NodeCategory`
  or the Solution id). No method was added.

### Deprecated

- `Flow\Enums\StateNamespace::Rag`: removed in the next major release; the RAG capability moves to a Solution.

## 0.35.0

### Added

- `Tenancy\Contracts\TenantDecommissionerInterface` (`@experimental`): removes a tenant completely and
  irreversibly. `decommission($tenantId, DecommissionReason)` returns `Tenancy\DTO\DecommissionedTenant`
  (`tenantId`, `slug`, `alreadyGone`, `mediaKeptInClientStorage`). It removes the provider-side channel webhooks, the
  webhook routing, the support access tokens, the media the installation holds (never objects in a client's own
  storage), the tenant's schema and its landlord row, so the slug is free at once; no backup is made. Implemented by
  Core; slow, so run it from a queued job. Idempotent: an unknown tenant is reported as `alreadyGone` and dispatches
  no event. A Pending tenant is refused with `Exceptions\TenantDecommissionFailedException` (`reason`, `tenantId`).
- Enums `DecommissionReason` (`owner_request`, `retention`) and `DecommissionFailure` (`pending`, `failed`) (both
  `@experimental`); new cases may be added in a minor release.
- `Tenancy\Events\TenantDecommissioned` (`@experimental`): dispatched by Core after a tenant was removed
  (`tenantId`, `slug`, `reason`); operator packages listen to erase their own data about it.
- `Tenancy\Contracts\TenantSelfDeletionPolicyInterface` (`@experimental`): `allows($tenantId)` tells whether a
  tenant's own owner may delete the workspace from its settings. Implemented by an operator package; Core's default
  answers false, so a self-hosted installation never offers it. Fast: may be called from an HTTP request.

## 0.34.0

### Added

- `Health\Contracts\InstallationHealthInterface` (`@experimental`): the health of the whole installation for a
  package that renders it. `report()` returns `Health\DTO\InstallationHealthReport` (`services`, `generatedAt`,
  `service()`), one `ServiceHealth` per probed service (`service`, `state`, `reason`, `checkedAt`, `endpoint`,
  `metrics`, `metric()`), each figure a `HealthMetric` (`name`, `value`, `unit`, `subject`) from the catalogue in its
  docblock. Enums `HealthState` (`up`, `down`, `unknown`, `disabled`), `MonitoredService` (`reverb`, `gateway`,
  `webhook_registry`, `queues`) and `HealthUnit`. Implemented by Core; it does not authorise, so ask
  `OperatorAccessInterface` for `OperatorSurface::Health` first. Nothing in it is a secret or names a tenant.

## 0.33.0

### Added

- `Channel\Ingress\IngressSpec` wire version 2 (`@experimental`): optional `signedPayload` (a template of the string
  the HMAC covers, with `{raw}` exactly once), `timestamp` (`IngressTimestamp`: a header and a tolerance of 1..3600
  seconds against replays), `formField` (the form field whose value is the JSON document when the body is not JSON) and
  `handshake` (`IngressHandshake`: answers a provider's challenge without enqueueing), plus `|` alternatives inside
  placeholders of the idempotency template. `wireVersion()` is 2 when any of them is used; every other spec still
  serialises as version 1, unchanged. A gateway that predates version 2 rejects such a spec and proxies the request to
  the application, so a connector keeps working before the gateway is upgraded.
- `IngressSpecExecutor::verify()` takes an optional `$now`; new `document()` and `handshakeResponse()`. The semantics
  are normative for every ingress runtime.
- `Channel\InboundEventIgnoredException` (`@experimental`): thrown by `normalize()` for a delivery that is not a user's
  message for the flow; Core drops it without a retry, a contact or a transcript.
- `Channel\Settings\ChannelSetupGuideInterface`, `ChannelSetupStep` and `ChannelSetupCopyKind` (`@experimental`): a
  `ChannelProfileInterface` may also implement the guide to tell a person what to do on the provider's side.

### Changed

- The documentation of `ProvidesIngressSpecInterface` no longer promises a PHP verification fallback for connector
  adapters.

## 0.32.0

### Added

- `Messaging\ButtonLimits` (`@experimental`): how many buttons a channel shows in one message (`maxButtons`), in one
  row (`maxButtonsPerRow`), and how many characters a label may have (`maxLabelLength`). `null` means no declared
  limit. Core warns a flow author whose flow exceeds them and never refuses the flow. A callback payload needs no
  limit here: `Button::MAX_PAYLOAD_BYTES` already holds for every channel.
- `Messaging\ChannelCapabilities` takes the limits as a second, optional constructor argument and exposes them as
  `buttonLimits`; a channel that declares none has no known limit.

## 0.31.0

### Changed

- **BREAKING:** `Messaging\OutboundMessage` no longer has `transportToken`. The envelope carries no secret, so it may
  be queued as it is; before, anyone who queued it wrote the channel's token into `jobs` and `failed_jobs`. Drop the
  `transportToken` argument where you build one.
- **BREAKING:** `Messaging\ProviderSenderInterface::deliver(OutboundMessage $message, ChannelInterface $channel)`: the
  sender gets the message's channel, loaded by Core in the request or job that sends it, and reads the credentials from
  `$channel->getConfig()` during the call, as the media uploader and downloader already do. A sender never keeps, logs
  or puts them into a result or an exception message.
- **BREAKING:** `Messaging\TypingCapableProviderInterface`: `indicateProcessing`, `refreshProcessing` and
  `stopProcessing` take the `ChannelInterface` instead of the token as a string. A `ProcessingIndicatorHandle` never
  holds credentials.
- `Channel\ChannelInterface::getConfig()` documents its shape: `token`, `secret_token`, `webhook_public_hash` and
  `options` (the channel's settings). `MessageSenderInterface::send()` documents that its implementation loads the
  channel by `channelId` when it sends.

## 0.30.0

### Added

- `Tenancy\Contracts\TenantOnboardingInterface` (`@experimental`) and `Tenancy\Exceptions\TenantOnboardingException`:
  an operator package restarts a tenant's first-run setup wizard (`restart`) and asks whether it is pending
  (`isPending`). Implemented by Core; restarting holds a working tenant's console in the wizard until its required
  steps are done, so the caller asks the operator to confirm first.

## 0.29.0

### Added

- `Operator\Contracts\OperatorAccessInterface` and `Operator\Enums\OperatorSurface`: where Core, the monitoring
  package and an operator layer agree who may look at the operator screens (Horizon, Pulse, Telescope, the log
  viewer, the health screen). `canView(Request, OperatorSurface)` answers yes or no; a surface an implementation does
  not know is a no. Core binds a default (a `single` installation's permitted staff; closed in `host` mode) and an
  operator layer rebinds it. Packages with operator screens ask the contract and bring no sign-in of their own. The
  package now requires `illuminate/http` for the request type.

## 0.28.1

### Changed

- Allows `illuminate/support` 13, so Core can move to Laravel 13. Nothing in the package changed.

## 0.28.0

### Added

- `Channel\Settings\ManagedChannelSettingsInterface`, experimental: where an integration hands Core the values it read
  from the provider for the `managed` fields of its channel's schema. `report(channelId, values)` takes a map of managed
  field key to value (a null removes the key); Core checks each value against the field's type and stores it, so a
  connector never writes the channel itself. Inject it into the connector's webhook registrar and call it after the
  provider answered; the registration payload carries the channel's id.
- `Channel\Settings\InvalidManagedSettingException`, experimental: thrown by `report()` for a key that is not a managed
  field of the channel's schema, or a value that does not fit the field's type.

## 0.27.0

### Added

- `Channel\Settings\ChannelProfileInterface`, experimental: what a channel type declares about itself, so Core renders
  its settings, validates them and shows its public link without naming the provider. `settings()` returns a
  `ChannelSettingsSchema` (`ChannelSettingField` entries of the types `ChannelSettingType::Text`, `Integer`, `Boolean`,
  `Choice` and `Choices`, whether the channel uses a webhook secret token and the pattern it must match), and
  `publicLink(config)` returns a `ChannelPublicLink` (username, handle, URL) from the stored `channels.config`. A field
  marked `managed` is written by the integration (a bot name read from the provider), never accepted from the form and
  kept when the form is saved. Fields are never secret: `config` is plain JSON.
- `Media\ChannelMediaLimitsInterface`, experimental: the largest file in bytes a provider accepts for each `MediaKind`.
  Tag the class `media.channel.limits`.
- `Connector\ConnectorChannel` takes `profile` and `mediaLimits`, both optional and after `capabilities`, so existing declarations keep
  working. A channel without a profile has no settings, any secret token and no public link.

## 0.26.0

### Added

- `Messaging\Button`, `ButtonAction` (`callback`, `reply`, `share_contact`, `share_location`) and `ButtonSet`,
  experimental: the buttons of a message described by what a press does, not by where a channel draws them. A callback
  button carries an opaque payload of at most `Button::MAX_PAYLOAD_BYTES` (64) bytes; a set never mixes callback
  buttons with other actions. `MessagePayload` takes them as a new last argument `buttons`; `type` stays `keyboard`.
  A connector reports a press on a callback button as `IncomingMessageType::CallbackQuery` with `text` set to the
  payload verbatim.
- `Messaging\ChannelCapability` and `ChannelCapabilities`, experimental: what a channel can do beyond text and media
  (callback, reply, contact and location buttons, removing the buttons of a sent message, buttons of older messages
  staying pressable). `Connector\ConnectorChannel` takes them as a new last argument `capabilities`; a channel that
  declares nothing is text and media only.
- The `remove_keyboard` payload type with `metadata.edit_message_id` is documented as the neutral "strip the buttons of
  a sent message" operation, sent only to a channel that declares `ChannelCapability::RemoveButtons`.

### Changed

- Core's flow messages now carry `MessagePayload::$buttons` and no longer fill `keyboard` (it is null). A connector that
  reads `keyboard` loses every button of a flow message: read `buttons` and translate the `ButtonSet` into the
  provider's format. `keyboard` is deprecated.
- `Messaging\MessagePayload::$keyboard` is deprecated: raw provider markup that only Telegram reads, and only when
  `buttons` is null. It is removed when Telegram's tests move with its module.

## 0.25.0

### Added

- `Solution\DTO\SolutionEntitlement::grants(grants, allowed, ?actionLabel, ?actionUrl)`: an operator can now grant a
  Solution (Core runs it without the tenant turning it on, and the tenant cannot turn it off: a plan's bundle, a
  running add-on) as well as allow it (the tenant turns it on itself). `grants`, `isGranted()` and `grantFor()` read
  the grants; `solutionIds` and `allows()` keep covering granted and allowed together, so a caller that knows only
  `allows()` treats a grant as allowed. `all()` and `only()` grant nothing and are unchanged.
- `Solution\DTO\SolutionGrant` (id, `Solution\Enums\SolutionGrantSource` `plan` or `addon`, an end and a note for
  display).
- `Solution\Contracts\SolutionStorefrontInterface`, experimental: `offersFor(tenantId)` lists the Solutions an
  operator offers a tenant to connect (`Solution\DTO\SolutionOffer` with trial days, a display-only
  `Solution\DTO\SolutionPrice` and whether a request is pending), and `connect(tenantId, solutionId, requestedBy)`
  starts a trial or sends a request (`Solution\DTO\SolutionConnectResult`, `Solution\Enums\SolutionConnectOutcome`).
  Asked only from Core's Solutions screen, never from a job.

### Changed

- `Solution\Contracts\SolutionEntitlementInterface`: the caller may now ask even when the tenant turned nothing on
  (a grant needs no activation), and may keep the grants of the last answer per tenant for a bounded time to run them
  while the operator cannot answer. The operator grants only what must run without the tenant's action.

## 0.24.0

### Added

- `Settings\Contracts\PlatformSettingsInterface`, experimental: Core's platform-wide settings (values for the whole
  installation, not one tenant). `definitions()` describes every field, `values()` says what is in effect and whether
  it is stored or the default, `update(changes, actor)` stores or resets values and records who did it. Implemented by
  Core; an operator package renders its panel from the definitions instead of keeping its own list.
- `Settings\DTO\PlatformSettingDefinition` (with `violation()`, the same check Core applies), `Settings\DTO\PlatformSettingValue`,
  `Settings\Enums\PlatformSettingType` and `Settings\Exceptions\InvalidPlatformSettingsException`, all experimental.

### Changed

- `Connector\ConnectorChannel`: the docblock now says Core builds each service inside the request or job that uses
  it, never shared across them (it said "per call", which Core never promised for media services).

## 0.23.0

### Added

- `Channel\ChannelInboundAdapterInterface`, experimental: the inbound half of a connector's channel
  (`normalize(array $payload): IncomingMessage`, plus `ingressSpec()`). Verification and the idempotency key stay
  declarative; a connector ships no verification code.
- `Connector\ConnectorChannel`, experimental: the classes that serve one channel type (sender, inbound adapter and
  optional webhook registrar and media services), as class names.
- `Connector\ConnectorRegistrarInterface`, experimental: `registerChannel()`, given by Core to one connector.
- `Lifecycle\AbstractConnectorServiceProvider::registerChannelsWith()`: Core's entry point for channel registration.

### Changed

- Experimental, breaking: `AbstractConnectorServiceProvider` now requires `registerChannels()`.

## 0.22.0

### Added

- `Media\ChannelMediaLinkPolicyInterface`: a channel type declares that it sends media by a public URL instead of
  uploading bytes (`channelType()`, `linkTtlSeconds(): ?int`). Core then hands it, in `MessagePayload::$media`, a
  signed link to the media file that expires, issued just before delivery, with `mime_type`, `size`, `file_name` and
  `kind`; the channel never issues links itself. Core caps the requested lifetime. A channel type with an uploader
  keeps uploading, so nothing changes for existing channels.

## 0.21.0

### Added

- Connector manifest, experimental: a connector is a deploy-time Composer package of type `fapost-connector`
  (`Solution\Manifest\ManifestSchema::CONNECTOR_PACKAGE_TYPE`) that brings a messaging channel. Its identity is the
  `extra.fapost` block of its `composer.json` (schema 1: `schema`, `id`, `name`, `description`, `provider`, `channels`),
  read without running its code by `Connector\Manifest\ConnectorManifestParser` into a
  `Connector\Manifest\ConnectorManifest`; `ConnectorManifestSchema` describes the format. The id, name and
  description rules, the `require` rules and the ban on Laravel package discovery are the Solution ones.
- `Lifecycle\AbstractConnectorServiceProvider`: base provider for a connector (`registerBindings()`, `bootConnector()`).
  Core boots a connector for the whole installation, with no per-tenant activation.

## 0.20.1

### Fixed

- `Channel\Ingress\IngressSpecExecutor::verify()` refuses every scheme but `none` when the channel secret is empty.
  Before, an empty secret matched a request with no `header_equals` header or `query_param` parameter, and as an
  HMAC key it let anyone sign a body. Every ingress runtime must do the same; Core's golden fixtures hold it.

## 0.20.0

### Added

- `Solution\Contracts\SolutionEntitlementInterface::entitlementFor(string $tenantId): SolutionEntitlement`: an operator
  package answers which installed Solutions a tenant may run (for example its plan's bundle and its active add-ons).
  Core runs a Solution only when the tenant turned it on, it is installed and it is entitled; a Solution the answer
  stops listing stops running with its activation and data kept, and runs again when the answer lists it again.
  Core refuses to turn on a Solution that is not entitled, asks at most once per tenant per request or job, and
  treats an exception as "keep what runs, refuse to turn anything on". Core binds a default that entitles every
  Solution, so nothing changes until an operator package implements it.
- `Solution\DTO\SolutionEntitlement`: `all()` (nothing restricted) or `only(list $solutionIds, ?string $actionLabel,
  ?string $actionUrl)` with an optional button for the tenant's admins; `allows()` and `isUnrestricted()`. `only()`
  drops duplicate ids and throws `InvalidArgumentException` on an empty id, an action with only a label or only a
  URL, or a URL that is not absolute http(s). Ids this image does not install are allowed.

## 0.19.0

### Added

- `Quota\Contracts\PeriodUsageInterface::reportFor(string $tenantId, string $locale): ?PeriodUsageReport`: an operator
  package reports how much of each per-period limit a tenant has used in its current period (used, limit, start and
  end of the period), and optionally one action button such as "Upgrade plan". Core shows it on the tenant admin's
  usage page and calls it at most once per page view, treating an exception as "not reported". Core binds a default
  that returns `null`, so nothing changes until an operator package implements it.
- `Quota\DTO\PeriodUsage` and `Quota\DTO\PeriodUsageReport`: the report's entries and envelope. Both validate in the
  constructor (non-negative numbers, a period that ends after it starts, no duplicate key, an action with a label and
  an absolute http(s) URL together) and throw `InvalidArgumentException`.

## 0.18.0

### Added

- `Quota\DTO\UsageDecision::approaching(int $limit, int $used, ?DateTimeImmutable $periodEndsAt = null)` and the
  `UsageDecision::$approaching` flag: an operator's usage meter returns it for an allowed unit that brings the
  period's use to its warning threshold, and Core warns the tenant's admins that the limit is close. Flag once per
  tenant, key and period; Core also sends at most one warning per limit and period. Nothing changes until a meter
  flags a decision.
- `UsageDecision::allowed()` takes an optional third argument `?DateTimeImmutable $periodEndsAt`; Core reads it from a
  warning and from a refusal, and ignores it on a plain allowed decision.
- `Quota\Enums\LimitNoticeReason::Approaching`: the reason Core passes to `LimitNoticeInterface::noticeFor()` when it
  asks for the wording of such a warning. An implementation of `LimitNoticeInterface` whose `match` has no default arm
  throws `UnhandledMatchError` on `Approaching`; Core catches the error, reports it and falls back to its own text.

### Changed

- Docs: per-assistant Solution routes are `assistant/{assistant}/apps/<id>/`. Core renamed the route parameter from
  `tenant` to `assistant` (Core's console route names moved from `filament.*` to `console.*` at the same time);
  the URIs did not change. A Solution that builds those URLs with `['tenant' => …]` must pass `['assistant' => …]`.

## 0.17.0

### Added

- `Contracts\CoreRegistrarInterface::registerActionHandler(class-string<ActionHandlerInterface>)`: a Solution
  registers an action handler by class. Core builds the handler on each call and reads `id()` from one throwaway
  instance at registration.
- `Lifecycle\AbstractSolutionServiceProvider::registerExtensionsWith(CoreRegistrarInterface $registrar)` (final):
  the entry point Core calls, once per process and with a registrar of its own per Solution.

### Changed

- **BREAKING:** `AbstractSolutionServiceProvider::boot()` no longer pulls a `CoreRegistrarInterface` from the
  container and no longer calls `registerExtensions()`; it only runs `bootSolution()`. Core calls
  `registerExtensionsWith()` before any `boot()`. A Solution that relied on `boot()` to register extensions needs
  nothing but to run under a Core that implements this.

## 0.16.0

### Changed

- Solution manifest: `console` and `admin` are reserved ids (`ManifestSchema::RESERVED_IDS`). They are the keys of
  Core's own applications in the console rail, and Core already refuses a Solution application under either key.
  This narrows what the manifest accepts, so it ships in a minor release: a Solution with either id is refused.

## 0.15.0

### Added

- `Console\*` (experimental): the contract through which a Solution adds UI to the console.
  - `Console\Contracts\ConsoleExtensionsInterface`, implemented by Core: `application()`, `contextAction()`,
    `shellElement()`, `dashboardWidget()`, `settingsTab()`, `tableColumn()`, `routes()`, `assistantRoutes()`.
  - `Console\Contracts\ColumnValuesInterface`, implemented by a Solution, with `Console\DTO\ColumnContext`.
  - DTOs `ConsoleApplication`, `MenuItem`, `ContextAction` (`link()`, `dialog()`), `ShellElement`,
    `DashboardWidget`, `SettingsTab`, `TableColumn`; each checks the format of its names and throws
    `InvalidArgumentException`.
  - Enums `ConsoleTarget`, `ShellSlot`, `DashboardTarget`, `SettingsTarget`, `TableTarget`, `ContextActionKind`,
    `WidgetSize`, `CellType`, `Tone`.
  - `Console\ConsoleNames` (name formats, `solutionOf()`) and
    `Console\Exceptions\InvalidConsoleDeclarationException`.
  - `Console\Bundle\UiBundleParser`, `UiBundleSchema`, `UiBundle`, `UiBundleParseResult`, `UiBundleViolation`:
    reading a Solution's `fapost-ui.json`, schema 1.
- Solution manifest: optional `extra.fapost.ui`, the path of the Solution's `fapost-ui.json` inside the package
  (experimental). `SolutionManifest` takes it as a new last constructor parameter `?string $ui = null`, so
  existing calls keep working.

## 0.14.0

### Changed

- Solution manifest: `solution` and `solutions` are reserved ids (`ManifestSchema::RESERVED_IDS`).
