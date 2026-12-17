<?php
/**
 * Agentgrid
 *
 * @category Jdcloud
 * @package  Jdcloud\Agentgrid
 * @author   Jdcloud <jdcloud-api@jd.com>
 * @license  Apache-2.0 http://www.apache.org/licenses/LICENSE-2.0
 * @link     https://www.jdcloud.com/help/faq
 */

namespace Jdcloud\Agentgrid;

use Jdcloud\JdCloudClient;
use Jdcloud\Api\Service;
use Jdcloud\Api\DocModel;
use Jdcloud\Api\ApiProvider;
use Jdcloud\PresignUrlMiddleware;

/**
 * Client used to interact with agentgrid.
 *
 * @method \Jdcloud\Result describeBrowserTools(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeBrowserToolsAsync(array $args = [])
 * @method \Jdcloud\Result createBrowserTool(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createBrowserToolAsync(array $args = [])
 * @method \Jdcloud\Result describeBrowserTool(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeBrowserToolAsync(array $args = [])
 * @method \Jdcloud\Result deleteBrowserTool(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteBrowserToolAsync(array $args = [])
 * @method \Jdcloud\Result describeBrowserToolSessions(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeBrowserToolSessionsAsync(array $args = [])
 * @method \Jdcloud\Result createBrowserToolSession(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createBrowserToolSessionAsync(array $args = [])
 * @method \Jdcloud\Result describeBrowserToolSession(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeBrowserToolSessionAsync(array $args = [])
 * @method \Jdcloud\Result deleteBrowserToolSession(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteBrowserToolSessionAsync(array $args = [])
 * @method \Jdcloud\Result createRuntimeEndpoint(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createRuntimeEndpointAsync(array $args = [])
 * @method \Jdcloud\Result describeRuntimeEndpoint(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeRuntimeEndpointAsync(array $args = [])
 * @method \Jdcloud\Result describeRuntimeEndpoints(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeRuntimeEndpointsAsync(array $args = [])
 * @method \Jdcloud\Result deleteRuntimeEndpoint(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteRuntimeEndpointAsync(array $args = [])
 * @method \Jdcloud\Result ingestTraces(array $args = [])
 * @method \GuzzleHttp\Promise\Promise ingestTracesAsync(array $args = [])
 * @method \Jdcloud\Result ingestMetrics(array $args = [])
 * @method \GuzzleHttp\Promise\Promise ingestMetricsAsync(array $args = [])
 * @method \Jdcloud\Result ingestLogs(array $args = [])
 * @method \GuzzleHttp\Promise\Promise ingestLogsAsync(array $args = [])
 * @method \Jdcloud\Result describePreheatedImages(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describePreheatedImagesAsync(array $args = [])
 * @method \Jdcloud\Result preheatImage(array $args = [])
 * @method \GuzzleHttp\Promise\Promise preheatImageAsync(array $args = [])
 * @method \Jdcloud\Result describePreheatedImage(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describePreheatedImageAsync(array $args = [])
 * @method \Jdcloud\Result updatePreheatedImage(array $args = [])
 * @method \GuzzleHttp\Promise\Promise updatePreheatedImageAsync(array $args = [])
 * @method \Jdcloud\Result deletePreheatedImage(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deletePreheatedImageAsync(array $args = [])
 * @method \Jdcloud\Result describeRuntimes(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeRuntimesAsync(array $args = [])
 * @method \Jdcloud\Result createRuntime(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createRuntimeAsync(array $args = [])
 * @method \Jdcloud\Result describeRuntime(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeRuntimeAsync(array $args = [])
 * @method \Jdcloud\Result deleteRuntime(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteRuntimeAsync(array $args = [])
 * @method \Jdcloud\Result updateRuntime(array $args = [])
 * @method \GuzzleHttp\Promise\Promise updateRuntimeAsync(array $args = [])
 * @method \Jdcloud\Result updateRuntimeAttributes(array $args = [])
 * @method \GuzzleHttp\Promise\Promise updateRuntimeAttributesAsync(array $args = [])
 * @method \Jdcloud\Result modifyRuntimeVersion(array $args = [])
 * @method \GuzzleHttp\Promise\Promise modifyRuntimeVersionAsync(array $args = [])
 * @method \Jdcloud\Result describeRuntimeVersions(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeRuntimeVersionsAsync(array $args = [])
 * @method \Jdcloud\Result getRuntimeSessions(array $args = [])
 * @method \GuzzleHttp\Promise\Promise getRuntimeSessionsAsync(array $args = [])
 * @method \Jdcloud\Result describeRuntimeSessionsByVersion(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeRuntimeSessionsByVersionAsync(array $args = [])
 * @method \Jdcloud\Result deleteRuntimeSession(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteRuntimeSessionAsync(array $args = [])
 * @method \Jdcloud\Result deleteRuntimeVersion(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteRuntimeVersionAsync(array $args = [])
 * @method \Jdcloud\Result describeSandboxes(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeSandboxesAsync(array $args = [])
 * @method \Jdcloud\Result createSandbox(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createSandboxAsync(array $args = [])
 * @method \Jdcloud\Result describeSandbox(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeSandboxAsync(array $args = [])
 * @method \Jdcloud\Result deleteSandbox(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteSandboxAsync(array $args = [])
 * @method \Jdcloud\Result updateSandboxNetwork(array $args = [])
 * @method \GuzzleHttp\Promise\Promise updateSandboxNetworkAsync(array $args = [])
 * @method \Jdcloud\Result setSandboxTimeout(array $args = [])
 * @method \GuzzleHttp\Promise\Promise setSandboxTimeoutAsync(array $args = [])
 * @method \Jdcloud\Result describeSandboxLogs(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeSandboxLogsAsync(array $args = [])
 * @method \Jdcloud\Result describeSandboxMetrics(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeSandboxMetricsAsync(array $args = [])
 * @method \Jdcloud\Result describeSandboxesMetrics(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeSandboxesMetricsAsync(array $args = [])
 * @method \Jdcloud\Result describeSandboxEvents(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeSandboxEventsAsync(array $args = [])
 * @method \Jdcloud\Result describeSandboxesEvents(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeSandboxesEventsAsync(array $args = [])
 * @method \Jdcloud\Result describeTeams(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeTeamsAsync(array $args = [])
 * @method \Jdcloud\Result createTeam(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createTeamAsync(array $args = [])
 * @method \Jdcloud\Result describeTeam(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeTeamAsync(array $args = [])
 * @method \Jdcloud\Result updateTeam(array $args = [])
 * @method \GuzzleHttp\Promise\Promise updateTeamAsync(array $args = [])
 * @method \Jdcloud\Result deleteTeam(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteTeamAsync(array $args = [])
 * @method \Jdcloud\Result describeApiKeys(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeApiKeysAsync(array $args = [])
 * @method \Jdcloud\Result createApiKey(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createApiKeyAsync(array $args = [])
 * @method \Jdcloud\Result describeApiKey(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeApiKeyAsync(array $args = [])
 * @method \Jdcloud\Result updateApiKey(array $args = [])
 * @method \GuzzleHttp\Promise\Promise updateApiKeyAsync(array $args = [])
 * @method \Jdcloud\Result deleteApiKey(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteApiKeyAsync(array $args = [])
 * @method \Jdcloud\Result describeTemplates(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeTemplatesAsync(array $args = [])
 * @method \Jdcloud\Result createTemplate(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createTemplateAsync(array $args = [])
 * @method \Jdcloud\Result describeTemplate(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeTemplateAsync(array $args = [])
 * @method \Jdcloud\Result updateTemplate(array $args = [])
 * @method \GuzzleHttp\Promise\Promise updateTemplateAsync(array $args = [])
 * @method \Jdcloud\Result deleteTemplate(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteTemplateAsync(array $args = [])
 * @method \Jdcloud\Result describeTemplateBuilds(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeTemplateBuildsAsync(array $args = [])
 * @method \Jdcloud\Result describeTemplateBuild(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeTemplateBuildAsync(array $args = [])
 * @method \Jdcloud\Result createTemplateBuild(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createTemplateBuildAsync(array $args = [])
 * @method \Jdcloud\Result describeCodeInterpreters(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeCodeInterpretersAsync(array $args = [])
 * @method \Jdcloud\Result createCodeInterpreter(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createCodeInterpreterAsync(array $args = [])
 * @method \Jdcloud\Result describeCodeInterpreter(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeCodeInterpreterAsync(array $args = [])
 * @method \Jdcloud\Result deleteCodeInterpreter(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCodeInterpreterAsync(array $args = [])
 * @method \Jdcloud\Result describeCodeInterpreterSessions(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeCodeInterpreterSessionsAsync(array $args = [])
 * @method \Jdcloud\Result createCodeInterpreterSession(array $args = [])
 * @method \GuzzleHttp\Promise\Promise createCodeInterpreterSessionAsync(array $args = [])
 * @method \Jdcloud\Result describeCodeInterpreterSession(array $args = [])
 * @method \GuzzleHttp\Promise\Promise describeCodeInterpreterSessionAsync(array $args = [])
 * @method \Jdcloud\Result deleteCodeInterpreterSession(array $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCodeInterpreterSessionAsync(array $args = [])
 */
class AgentgridClient extends JdCloudClient
{
    public function __construct(array $args)
    {
        $args['with_resolved'] = function (array $args) {
            $this->getHandlerList()->appendInit(
                PresignUrlMiddleware::wrap(
                    $this,
                    $args['endpoint_provider'],
                    [
                        'operations' => [
                        ],
                        'service' => 'agentgrid',
                        'presign_param' => 'PresignedUrl',
                    ]
                ),
                'agentgrid'
            );
        };

        parent::__construct($args);
    }
}