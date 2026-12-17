<?php
// This file was auto-generated
return [
//    'version' => '',
    'metadata' =>
    [
//        'apiVersion' => '',
//        'endpointPrefix' => 'agentgrid',
        'protocol' => 'json',
//        'serviceFullName' => 'agentgrid',
//        'serviceId' => 'agentgrid',
    ],
    'operations' => [
        'DescribeBrowserTools' => [
            'name' => 'DescribeBrowserTools',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/browserTools',
            ],
            'input' => [ 'shape' => 'DescribeBrowserToolsRequestShape', ],
            'output' => [ 'shape' => 'DescribeBrowserToolsResponseShape', ],
        ],
        'CreateBrowserTool' => [
            'name' => 'CreateBrowserTool',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/browserTools',
            ],
            'input' => [ 'shape' => 'CreateBrowserToolRequestShape', ],
            'output' => [ 'shape' => 'CreateBrowserToolResponseShape', ],
        ],
        'DescribeBrowserTool' => [
            'name' => 'DescribeBrowserTool',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/browserTools/{browserToolId}',
            ],
            'input' => [ 'shape' => 'DescribeBrowserToolRequestShape', ],
            'output' => [ 'shape' => 'DescribeBrowserToolResponseShape', ],
        ],
        'DeleteBrowserTool' => [
            'name' => 'DeleteBrowserTool',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/browserTools/{browserToolId}',
            ],
            'input' => [ 'shape' => 'DeleteBrowserToolRequestShape', ],
            'output' => [ 'shape' => 'DeleteBrowserToolResponseShape', ],
        ],
        'DescribeBrowserToolSessions' => [
            'name' => 'DescribeBrowserToolSessions',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/browserTools/{browserToolId}/sessions',
            ],
            'input' => [ 'shape' => 'DescribeBrowserToolSessionsRequestShape', ],
            'output' => [ 'shape' => 'DescribeBrowserToolSessionsResponseShape', ],
        ],
        'CreateBrowserToolSession' => [
            'name' => 'CreateBrowserToolSession',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/browserTools/{browserToolId}/sessions',
            ],
            'input' => [ 'shape' => 'CreateBrowserToolSessionRequestShape', ],
            'output' => [ 'shape' => 'CreateBrowserToolSessionResponseShape', ],
        ],
        'DescribeBrowserToolSession' => [
            'name' => 'DescribeBrowserToolSession',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/browserTools/{browserToolId}/sessions/{sessionId}',
            ],
            'input' => [ 'shape' => 'DescribeBrowserToolSessionRequestShape', ],
            'output' => [ 'shape' => 'DescribeBrowserToolSessionResponseShape', ],
        ],
        'DeleteBrowserToolSession' => [
            'name' => 'DeleteBrowserToolSession',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/browserTools/{browserToolId}/sessions/{sessionId}:delete',
            ],
            'input' => [ 'shape' => 'DeleteBrowserToolSessionRequestShape', ],
            'output' => [ 'shape' => 'DeleteBrowserToolSessionResponseShape', ],
        ],
        'CreateRuntimeEndpoint' => [
            'name' => 'CreateRuntimeEndpoint',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}:createEndpoint',
            ],
            'input' => [ 'shape' => 'CreateRuntimeEndpointRequestShape', ],
            'output' => [ 'shape' => 'CreateRuntimeEndpointResponseShape', ],
        ],
        'DescribeRuntimeEndpoint' => [
            'name' => 'DescribeRuntimeEndpoint',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}:describeEndpoint',
            ],
            'input' => [ 'shape' => 'DescribeRuntimeEndpointRequestShape', ],
            'output' => [ 'shape' => 'DescribeRuntimeEndpointResponseShape', ],
        ],
        'DescribeRuntimeEndpoints' => [
            'name' => 'DescribeRuntimeEndpoints',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/endpoints',
            ],
            'input' => [ 'shape' => 'DescribeRuntimeEndpointsRequestShape', ],
            'output' => [ 'shape' => 'DescribeRuntimeEndpointsResponseShape', ],
        ],
        'DeleteRuntimeEndpoint' => [
            'name' => 'DeleteRuntimeEndpoint',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}:deleteEndpoint',
            ],
            'input' => [ 'shape' => 'DeleteRuntimeEndpointRequestShape', ],
            'output' => [ 'shape' => 'DeleteRuntimeEndpointResponseShape', ],
        ],
        'IngestTraces' => [
            'name' => 'IngestTraces',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/traces',
            ],
            'input' => [ 'shape' => 'IngestTracesRequestShape', ],
            'output' => [ 'shape' => 'IngestTracesResponseShape', ],
        ],
        'IngestMetrics' => [
            'name' => 'IngestMetrics',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/metrics',
            ],
            'input' => [ 'shape' => 'IngestMetricsRequestShape', ],
            'output' => [ 'shape' => 'IngestMetricsResponseShape', ],
        ],
        'IngestLogs' => [
            'name' => 'IngestLogs',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/logs',
            ],
            'input' => [ 'shape' => 'IngestLogsRequestShape', ],
            'output' => [ 'shape' => 'IngestLogsResponseShape', ],
        ],
        'DescribePreheatedImages' => [
            'name' => 'DescribePreheatedImages',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/preheatedImages',
            ],
            'input' => [ 'shape' => 'DescribePreheatedImagesRequestShape', ],
            'output' => [ 'shape' => 'DescribePreheatedImagesResponseShape', ],
        ],
        'PreheatImage' => [
            'name' => 'PreheatImage',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/preheatedImages',
            ],
            'input' => [ 'shape' => 'PreheatImageRequestShape', ],
            'output' => [ 'shape' => 'PreheatImageResponseShape', ],
        ],
        'DescribePreheatedImage' => [
            'name' => 'DescribePreheatedImage',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/preheatedImages/{imageId}',
            ],
            'input' => [ 'shape' => 'DescribePreheatedImageRequestShape', ],
            'output' => [ 'shape' => 'DescribePreheatedImageResponseShape', ],
        ],
        'UpdatePreheatedImage' => [
            'name' => 'UpdatePreheatedImage',
            'http' => [
                'method' => 'PATCH',
                'requestUri' => '/v1/regions/{regionId}/preheatedImages/{imageId}',
            ],
            'input' => [ 'shape' => 'UpdatePreheatedImageRequestShape', ],
            'output' => [ 'shape' => 'UpdatePreheatedImageResponseShape', ],
        ],
        'DeletePreheatedImage' => [
            'name' => 'DeletePreheatedImage',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/preheatedImages/{imageId}',
            ],
            'input' => [ 'shape' => 'DeletePreheatedImageRequestShape', ],
            'output' => [ 'shape' => 'DeletePreheatedImageResponseShape', ],
        ],
        'DescribeRuntimes' => [
            'name' => 'DescribeRuntimes',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/runtimes',
            ],
            'input' => [ 'shape' => 'DescribeRuntimesRequestShape', ],
            'output' => [ 'shape' => 'DescribeRuntimesResponseShape', ],
        ],
        'CreateRuntime' => [
            'name' => 'CreateRuntime',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/runtimes',
            ],
            'input' => [ 'shape' => 'CreateRuntimeRequestShape', ],
            'output' => [ 'shape' => 'CreateRuntimeResponseShape', ],
        ],
        'DescribeRuntime' => [
            'name' => 'DescribeRuntime',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}',
            ],
            'input' => [ 'shape' => 'DescribeRuntimeRequestShape', ],
            'output' => [ 'shape' => 'DescribeRuntimeResponseShape', ],
        ],
        'DeleteRuntime' => [
            'name' => 'DeleteRuntime',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}',
            ],
            'input' => [ 'shape' => 'DeleteRuntimeRequestShape', ],
            'output' => [ 'shape' => 'DeleteRuntimeResponseShape', ],
        ],
        'UpdateRuntime' => [
            'name' => 'UpdateRuntime',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}:updateRuntime',
            ],
            'input' => [ 'shape' => 'UpdateRuntimeRequestShape', ],
            'output' => [ 'shape' => 'UpdateRuntimeResponseShape', ],
        ],
        'UpdateRuntimeAttributes' => [
            'name' => 'UpdateRuntimeAttributes',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}:updateRuntimeAttributes',
            ],
            'input' => [ 'shape' => 'UpdateRuntimeAttributesRequestShape', ],
            'output' => [ 'shape' => 'UpdateRuntimeAttributesResponseShape', ],
        ],
        'ModifyRuntimeVersion' => [
            'name' => 'ModifyRuntimeVersion',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}/versions/{version}:modifyRuntimeVersion',
            ],
            'input' => [ 'shape' => 'ModifyRuntimeVersionRequestShape', ],
            'output' => [ 'shape' => 'ModifyRuntimeVersionResponseShape', ],
        ],
        'DescribeRuntimeVersions' => [
            'name' => 'DescribeRuntimeVersions',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}/versions',
            ],
            'input' => [ 'shape' => 'DescribeRuntimeVersionsRequestShape', ],
            'output' => [ 'shape' => 'DescribeRuntimeVersionsResponseShape', ],
        ],
        'GetRuntimeSessions' => [
            'name' => 'GetRuntimeSessions',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}/sessions',
            ],
            'input' => [ 'shape' => 'GetRuntimeSessionsRequestShape', ],
            'output' => [ 'shape' => 'GetRuntimeSessionsResponseShape', ],
        ],
        'DescribeRuntimeSessionsByVersion' => [
            'name' => 'DescribeRuntimeSessionsByVersion',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}/versions/{version}/sessions',
            ],
            'input' => [ 'shape' => 'DescribeRuntimeSessionsByVersionRequestShape', ],
            'output' => [ 'shape' => 'DescribeRuntimeSessionsByVersionResponseShape', ],
        ],
        'DeleteRuntimeSession' => [
            'name' => 'DeleteRuntimeSession',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}/versions/{version}/sessions/{sessionId}:delete',
            ],
            'input' => [ 'shape' => 'DeleteRuntimeSessionRequestShape', ],
            'output' => [ 'shape' => 'DeleteRuntimeSessionResponseShape', ],
        ],
        'DeleteRuntimeVersion' => [
            'name' => 'DeleteRuntimeVersion',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/runtimes/{runtimeId}/versions/{version}:deleteRuntimeVersion',
            ],
            'input' => [ 'shape' => 'DeleteRuntimeVersionRequestShape', ],
            'output' => [ 'shape' => 'DeleteRuntimeVersionResponseShape', ],
        ],
        'DescribeSandboxes' => [
            'name' => 'DescribeSandboxes',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/sandboxes',
            ],
            'input' => [ 'shape' => 'DescribeSandboxesRequestShape', ],
            'output' => [ 'shape' => 'DescribeSandboxesResponseShape', ],
        ],
        'CreateSandbox' => [
            'name' => 'CreateSandbox',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/sandboxes',
            ],
            'input' => [ 'shape' => 'CreateSandboxRequestShape', ],
            'output' => [ 'shape' => 'CreateSandboxResponseShape', ],
        ],
        'DescribeSandbox' => [
            'name' => 'DescribeSandbox',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/sandboxes/{sandboxId}',
            ],
            'input' => [ 'shape' => 'DescribeSandboxRequestShape', ],
            'output' => [ 'shape' => 'DescribeSandboxResponseShape', ],
        ],
        'DeleteSandbox' => [
            'name' => 'DeleteSandbox',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/sandboxes/{sandboxId}',
            ],
            'input' => [ 'shape' => 'DeleteSandboxRequestShape', ],
            'output' => [ 'shape' => 'DeleteSandboxResponseShape', ],
        ],
        'UpdateSandboxNetwork' => [
            'name' => 'UpdateSandboxNetwork',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/sandboxes/{sandboxId}:updateNetwork',
            ],
            'input' => [ 'shape' => 'UpdateSandboxNetworkRequestShape', ],
            'output' => [ 'shape' => 'UpdateSandboxNetworkResponseShape', ],
        ],
        'SetSandboxTimeout' => [
            'name' => 'SetSandboxTimeout',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/sandboxes/{sandboxId}:setTimeout',
            ],
            'input' => [ 'shape' => 'SetSandboxTimeoutRequestShape', ],
            'output' => [ 'shape' => 'SetSandboxTimeoutResponseShape', ],
        ],
        'DescribeSandboxLogs' => [
            'name' => 'DescribeSandboxLogs',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/sandboxes/{sandboxId}/logs',
            ],
            'input' => [ 'shape' => 'DescribeSandboxLogsRequestShape', ],
            'output' => [ 'shape' => 'DescribeSandboxLogsResponseShape', ],
        ],
        'DescribeSandboxMetrics' => [
            'name' => 'DescribeSandboxMetrics',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/sandboxes/{sandboxId}/metrics',
            ],
            'input' => [ 'shape' => 'DescribeSandboxMetricsRequestShape', ],
            'output' => [ 'shape' => 'DescribeSandboxMetricsResponseShape', ],
        ],
        'DescribeSandboxesMetrics' => [
            'name' => 'DescribeSandboxesMetrics',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/sandboxMetrics',
            ],
            'input' => [ 'shape' => 'DescribeSandboxesMetricsRequestShape', ],
            'output' => [ 'shape' => 'DescribeSandboxesMetricsResponseShape', ],
        ],
        'DescribeSandboxEvents' => [
            'name' => 'DescribeSandboxEvents',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/sandboxes/{sandboxId}/events',
            ],
            'input' => [ 'shape' => 'DescribeSandboxEventsRequestShape', ],
            'output' => [ 'shape' => 'DescribeSandboxEventsResponseShape', ],
        ],
        'DescribeSandboxesEvents' => [
            'name' => 'DescribeSandboxesEvents',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/sandboxEvents',
            ],
            'input' => [ 'shape' => 'DescribeSandboxesEventsRequestShape', ],
            'output' => [ 'shape' => 'DescribeSandboxesEventsResponseShape', ],
        ],
        'DescribeTeams' => [
            'name' => 'DescribeTeams',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/teams',
            ],
            'input' => [ 'shape' => 'DescribeTeamsRequestShape', ],
            'output' => [ 'shape' => 'DescribeTeamsResponseShape', ],
        ],
        'CreateTeam' => [
            'name' => 'CreateTeam',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/teams',
            ],
            'input' => [ 'shape' => 'CreateTeamRequestShape', ],
            'output' => [ 'shape' => 'CreateTeamResponseShape', ],
        ],
        'DescribeTeam' => [
            'name' => 'DescribeTeam',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/teams/{teamId}',
            ],
            'input' => [ 'shape' => 'DescribeTeamRequestShape', ],
            'output' => [ 'shape' => 'DescribeTeamResponseShape', ],
        ],
        'UpdateTeam' => [
            'name' => 'UpdateTeam',
            'http' => [
                'method' => 'PATCH',
                'requestUri' => '/v1/regions/{regionId}/teams/{teamId}',
            ],
            'input' => [ 'shape' => 'UpdateTeamRequestShape', ],
            'output' => [ 'shape' => 'UpdateTeamResponseShape', ],
        ],
        'DeleteTeam' => [
            'name' => 'DeleteTeam',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/teams/{teamId}',
            ],
            'input' => [ 'shape' => 'DeleteTeamRequestShape', ],
            'output' => [ 'shape' => 'DeleteTeamResponseShape', ],
        ],
        'DescribeApiKeys' => [
            'name' => 'DescribeApiKeys',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/apiKeys',
            ],
            'input' => [ 'shape' => 'DescribeApiKeysRequestShape', ],
            'output' => [ 'shape' => 'DescribeApiKeysResponseShape', ],
        ],
        'CreateApiKey' => [
            'name' => 'CreateApiKey',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/apiKeys',
            ],
            'input' => [ 'shape' => 'CreateApiKeyRequestShape', ],
            'output' => [ 'shape' => 'CreateApiKeyResponseShape', ],
        ],
        'DescribeApiKey' => [
            'name' => 'DescribeApiKey',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/apiKeys/{apiKeyId}',
            ],
            'input' => [ 'shape' => 'DescribeApiKeyRequestShape', ],
            'output' => [ 'shape' => 'DescribeApiKeyResponseShape', ],
        ],
        'UpdateApiKey' => [
            'name' => 'UpdateApiKey',
            'http' => [
                'method' => 'PATCH',
                'requestUri' => '/v1/regions/{regionId}/apiKeys/{apiKeyId}',
            ],
            'input' => [ 'shape' => 'UpdateApiKeyRequestShape', ],
            'output' => [ 'shape' => 'UpdateApiKeyResponseShape', ],
        ],
        'DeleteApiKey' => [
            'name' => 'DeleteApiKey',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/apiKeys/{apiKeyId}',
            ],
            'input' => [ 'shape' => 'DeleteApiKeyRequestShape', ],
            'output' => [ 'shape' => 'DeleteApiKeyResponseShape', ],
        ],
        'DescribeTemplates' => [
            'name' => 'DescribeTemplates',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/templates',
            ],
            'input' => [ 'shape' => 'DescribeTemplatesRequestShape', ],
            'output' => [ 'shape' => 'DescribeTemplatesResponseShape', ],
        ],
        'CreateTemplate' => [
            'name' => 'CreateTemplate',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/templates',
            ],
            'input' => [ 'shape' => 'CreateTemplateRequestShape', ],
            'output' => [ 'shape' => 'CreateTemplateResponseShape', ],
        ],
        'DescribeTemplate' => [
            'name' => 'DescribeTemplate',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/templates/{templateId}',
            ],
            'input' => [ 'shape' => 'DescribeTemplateRequestShape', ],
            'output' => [ 'shape' => 'DescribeTemplateResponseShape', ],
        ],
        'UpdateTemplate' => [
            'name' => 'UpdateTemplate',
            'http' => [
                'method' => 'PATCH',
                'requestUri' => '/v1/regions/{regionId}/templates/{templateId}',
            ],
            'input' => [ 'shape' => 'UpdateTemplateRequestShape', ],
            'output' => [ 'shape' => 'UpdateTemplateResponseShape', ],
        ],
        'DeleteTemplate' => [
            'name' => 'DeleteTemplate',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/templates/{templateId}',
            ],
            'input' => [ 'shape' => 'DeleteTemplateRequestShape', ],
            'output' => [ 'shape' => 'DeleteTemplateResponseShape', ],
        ],
        'DescribeTemplateBuilds' => [
            'name' => 'DescribeTemplateBuilds',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/templates/{templateId}/builds',
            ],
            'input' => [ 'shape' => 'DescribeTemplateBuildsRequestShape', ],
            'output' => [ 'shape' => 'DescribeTemplateBuildsResponseShape', ],
        ],
        'DescribeTemplateBuild' => [
            'name' => 'DescribeTemplateBuild',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/templates/{templateId}/builds/{buildId}',
            ],
            'input' => [ 'shape' => 'DescribeTemplateBuildRequestShape', ],
            'output' => [ 'shape' => 'DescribeTemplateBuildResponseShape', ],
        ],
        'CreateTemplateBuild' => [
            'name' => 'CreateTemplateBuild',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/templates/{templateId}/builds/{buildId}',
            ],
            'input' => [ 'shape' => 'CreateTemplateBuildRequestShape', ],
            'output' => [ 'shape' => 'CreateTemplateBuildResponseShape', ],
        ],
        'DescribeCodeInterpreters' => [
            'name' => 'DescribeCodeInterpreters',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/codeInterpreters',
            ],
            'input' => [ 'shape' => 'DescribeCodeInterpretersRequestShape', ],
            'output' => [ 'shape' => 'DescribeCodeInterpretersResponseShape', ],
        ],
        'CreateCodeInterpreter' => [
            'name' => 'CreateCodeInterpreter',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/codeInterpreters',
            ],
            'input' => [ 'shape' => 'CreateCodeInterpreterRequestShape', ],
            'output' => [ 'shape' => 'CreateCodeInterpreterResponseShape', ],
        ],
        'DescribeCodeInterpreter' => [
            'name' => 'DescribeCodeInterpreter',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/codeInterpreters/{codeInterpreterId}',
            ],
            'input' => [ 'shape' => 'DescribeCodeInterpreterRequestShape', ],
            'output' => [ 'shape' => 'DescribeCodeInterpreterResponseShape', ],
        ],
        'DeleteCodeInterpreter' => [
            'name' => 'DeleteCodeInterpreter',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/codeInterpreters/{codeInterpreterId}',
            ],
            'input' => [ 'shape' => 'DeleteCodeInterpreterRequestShape', ],
            'output' => [ 'shape' => 'DeleteCodeInterpreterResponseShape', ],
        ],
        'DescribeCodeInterpreterSessions' => [
            'name' => 'DescribeCodeInterpreterSessions',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/codeInterpreters/{codeInterpreterId}/sessions',
            ],
            'input' => [ 'shape' => 'DescribeCodeInterpreterSessionsRequestShape', ],
            'output' => [ 'shape' => 'DescribeCodeInterpreterSessionsResponseShape', ],
        ],
        'CreateCodeInterpreterSession' => [
            'name' => 'CreateCodeInterpreterSession',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/codeInterpreters/{codeInterpreterId}/sessions',
            ],
            'input' => [ 'shape' => 'CreateCodeInterpreterSessionRequestShape', ],
            'output' => [ 'shape' => 'CreateCodeInterpreterSessionResponseShape', ],
        ],
        'DescribeCodeInterpreterSession' => [
            'name' => 'DescribeCodeInterpreterSession',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/codeInterpreters/{codeInterpreterId}/sessions/{sessionId}',
            ],
            'input' => [ 'shape' => 'DescribeCodeInterpreterSessionRequestShape', ],
            'output' => [ 'shape' => 'DescribeCodeInterpreterSessionResponseShape', ],
        ],
        'DeleteCodeInterpreterSession' => [
            'name' => 'DeleteCodeInterpreterSession',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/codeInterpreters/{codeInterpreterId}/sessions/{sessionId}:delete',
            ],
            'input' => [ 'shape' => 'DeleteCodeInterpreterSessionRequestShape', ],
            'output' => [ 'shape' => 'DeleteCodeInterpreterSessionResponseShape', ],
        ],
    ],
    'shapes' => [
        'ApiKeyView' => [
            'type' => 'structure',
            'members' => [
                'apiKeyId' => [ 'type' => 'string', 'locationName' => 'apiKeyId', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'apiKey' => [ 'type' => 'string', 'locationName' => 'apiKey', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'ImageConfiguration' => [
            'type' => 'structure',
            'members' => [
                'imageUrl' => [ 'type' => 'string', 'locationName' => 'imageUrl', ],
                'command' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'args' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
            ],
        ],
        'ArtifactConfiguration' => [
            'type' => 'structure',
            'members' => [
                'image' =>  [ 'shape' => 'ImageConfiguration', ],
            ],
        ],
        'ArtifactView' => [
            'type' => 'structure',
            'members' => [
                'image' =>  [ 'shape' => 'ImageView', ],
            ],
        ],
        'ImageView' => [
            'type' => 'structure',
            'members' => [
                'imageUrl' => [ 'type' => 'string', 'locationName' => 'imageUrl', ],
                'command' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'args' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
            ],
        ],
        'AuthorizerConfiguration' => [
            'type' => 'structure',
            'members' => [
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
            ],
        ],
        'BrowserToolSession' => [
            'type' => 'structure',
            'members' => [
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'persistent' => [ 'type' => 'boolean', 'locationName' => 'persistent', ],
                'maxLifeTime' => [ 'type' => 'integer', 'locationName' => 'maxLifeTime', ],
                'cdpEndpoint' => [ 'type' => 'string', 'locationName' => 'cdpEndpoint', ],
                'vncEndpoint' => [ 'type' => 'string', 'locationName' => 'vncEndpoint', ],
                'vncAccessToken' => [ 'type' => 'string', 'locationName' => 'vncAccessToken', ],
                'failureReason' => [ 'type' => 'string', 'locationName' => 'failureReason', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'expireTime' => [ 'type' => 'string', 'locationName' => 'expireTime', ],
            ],
        ],
        'ResourceSpecificationView' => [
            'type' => 'structure',
            'members' => [
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
            ],
        ],
        'ResourceView' => [
            'type' => 'structure',
            'members' => [
                'specification' =>  [ 'shape' => 'ResourceSpecificationView', ],
            ],
        ],
        'LogConfigurationView' => [
            'type' => 'structure',
            'members' => [
                'enabled' => [ 'type' => 'boolean', 'locationName' => 'enabled', ],
                'logsetId' => [ 'type' => 'string', 'locationName' => 'logsetId', ],
                'logtopicId' => [ 'type' => 'string', 'locationName' => 'logtopicId', ],
                'collectStandardOutput' => [ 'type' => 'boolean', 'locationName' => 'collectStandardOutput', ],
                'customFilePaths' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'Tag' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'BrowserTool' => [
            'type' => 'structure',
            'members' => [
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'apiKey' => [ 'type' => 'string', 'locationName' => 'apiKey', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'network' => [ 'type' => 'string', 'locationName' => 'network', ],
                'resource' =>  [ 'shape' => 'ResourceView', ],
                'logConfigurationView' =>  [ 'shape' => 'LogConfigurationView', ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'Tag', ], ],
                'resourceGroupId' => [ 'type' => 'string', 'locationName' => 'resourceGroupId', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'CertificateLocation' => [
            'type' => 'structure',
            'members' => [
                'secretsManager' =>  [ 'shape' => 'SecretsManagerLocation', ],
            ],
        ],
        'SecretsManagerLocation' => [
            'type' => 'structure',
            'members' => [
                'secretArn' => [ 'type' => 'string', 'locationName' => 'secretArn', ],
            ],
        ],
        'Certificate' => [
            'type' => 'structure',
            'members' => [
                'location' =>  [ 'shape' => 'CertificateLocation', ],
            ],
        ],
        'CfsAccessPointConfiguration' => [
            'type' => 'structure',
            'members' => [
                'fileSystemId' => [ 'type' => 'string', 'locationName' => 'fileSystemId', ],
                'path' => [ 'type' => 'string', 'locationName' => 'path', ],
                'mountPath' => [ 'type' => 'string', 'locationName' => 'mountPath', ],
                'readOnly' => [ 'type' => 'boolean', 'locationName' => 'readOnly', ],
            ],
        ],
        'CfsAccessPointView' => [
            'type' => 'structure',
            'members' => [
                'fileSystemId' => [ 'type' => 'string', 'locationName' => 'fileSystemId', ],
                'path' => [ 'type' => 'string', 'locationName' => 'path', ],
                'mountPath' => [ 'type' => 'string', 'locationName' => 'mountPath', ],
                'readOnly' => [ 'type' => 'boolean', 'locationName' => 'readOnly', ],
            ],
        ],
        'OssLocationConfiguration' => [
            'type' => 'structure',
            'members' => [
                'bucket' => [ 'type' => 'string', 'locationName' => 'bucket', ],
                'prefix' => [ 'type' => 'string', 'locationName' => 'prefix', ],
                'versionId' => [ 'type' => 'string', 'locationName' => 'versionId', ],
            ],
        ],
        'CodeConfiguration' => [
            'type' => 'structure',
            'members' => [
                'ossLocation' =>  [ 'shape' => 'OssLocationConfiguration', ],
                'entryPoint' => [ 'type' => 'string', 'locationName' => 'entryPoint', ],
                'runtimeEnvironment' => [ 'type' => 'string', 'locationName' => 'runtimeEnvironment', ],
            ],
        ],
        'ToolResultStructuredContent' => [
            'type' => 'structure',
            'members' => [
                'executionTime' => [ 'type' => 'double', 'locationName' => 'executionTime', ],
                'exitCode' => [ 'type' => 'integer', 'locationName' => 'exitCode', ],
                'stderr' => [ 'type' => 'string', 'locationName' => 'stderr', ],
                'stdout' => [ 'type' => 'string', 'locationName' => 'stdout', ],
                'taskId' => [ 'type' => 'string', 'locationName' => 'taskId', ],
                'taskStatus' => [ 'type' => 'string', 'locationName' => 'taskStatus', ],
            ],
        ],
        'ContentBlock' => [
            'type' => 'structure',
            'members' => [
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
                'data' => [ 'type' => 'string', 'locationName' => 'data', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'mimeType' => [ 'type' => 'string', 'locationName' => 'mimeType', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'resource' =>  [ 'shape' => 'ResourceContent', ],
                'size' => [ 'type' => 'long', 'locationName' => 'size', ],
                'text' => [ 'type' => 'string', 'locationName' => 'text', ],
                'uri' => [ 'type' => 'string', 'locationName' => 'uri', ],
            ],
        ],
        'ResourceContent' => [
            'type' => 'structure',
            'members' => [
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
                'blob' => [ 'type' => 'string', 'locationName' => 'blob', ],
                'mimeType' => [ 'type' => 'string', 'locationName' => 'mimeType', ],
                'text' => [ 'type' => 'string', 'locationName' => 'text', ],
                'uri' => [ 'type' => 'string', 'locationName' => 'uri', ],
            ],
        ],
        'CodeInterpreterSession' => [
            'type' => 'structure',
            'members' => [
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'persistent' => [ 'type' => 'boolean', 'locationName' => 'persistent', ],
                'maxLifeTime' => [ 'type' => 'integer', 'locationName' => 'maxLifeTime', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'CodeInterpreter' => [
            'type' => 'structure',
            'members' => [
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'apiKey' => [ 'type' => 'string', 'locationName' => 'apiKey', ],
                'failureReason' => [ 'type' => 'string', 'locationName' => 'failureReason', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'network' => [ 'type' => 'string', 'locationName' => 'network', ],
                'resource' =>  [ 'shape' => 'ResourceView', ],
                'logConfigurationView' =>  [ 'shape' => 'LogConfigurationView', ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'Tag', ], ],
                'resourceGroupId' => [ 'type' => 'string', 'locationName' => 'resourceGroupId', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'CodeView' => [
            'type' => 'structure',
            'members' => [
                'ossLocation' =>  [ 'shape' => 'OssLocationView', ],
                'entryPoint' => [ 'type' => 'string', 'locationName' => 'entryPoint', ],
                'runtimeEnvironment' => [ 'type' => 'string', 'locationName' => 'runtimeEnvironment', ],
            ],
        ],
        'OssLocationView' => [
            'type' => 'structure',
            'members' => [
                'bucket' => [ 'type' => 'string', 'locationName' => 'bucket', ],
                'prefix' => [ 'type' => 'string', 'locationName' => 'prefix', ],
                'versionId' => [ 'type' => 'string', 'locationName' => 'versionId', ],
            ],
        ],
        'Env' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'EnvConfiguration' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'FileSystemConfiguration' => [
            'type' => 'structure',
            'members' => [
                'ossAccessPoints' => [ 'type' => 'list', 'member' => [ 'shape' => 'OssAccessPointConfiguration', ], ],
                'cfsAccessPoints' => [ 'type' => 'list', 'member' => [ 'shape' => 'CfsAccessPointConfiguration', ], ],
            ],
        ],
        'OssAccessPointConfiguration' => [
            'type' => 'structure',
            'members' => [
                'bucketName' => [ 'type' => 'string', 'locationName' => 'bucketName', ],
                'bucketPath' => [ 'type' => 'string', 'locationName' => 'bucketPath', ],
                'mountPath' => [ 'type' => 'string', 'locationName' => 'mountPath', ],
                'readOnly' => [ 'type' => 'boolean', 'locationName' => 'readOnly', ],
            ],
        ],
        'FileSystemView' => [
            'type' => 'structure',
            'members' => [
                'ossAccessPoints' => [ 'type' => 'list', 'member' => [ 'shape' => 'OssAccessPointView', ], ],
                'cfsAccessPoints' => [ 'type' => 'list', 'member' => [ 'shape' => 'CfsAccessPointView', ], ],
            ],
        ],
        'OssAccessPointView' => [
            'type' => 'structure',
            'members' => [
                'bucketName' => [ 'type' => 'string', 'locationName' => 'bucketName', ],
                'bucketPath' => [ 'type' => 'string', 'locationName' => 'bucketPath', ],
                'mountPath' => [ 'type' => 'string', 'locationName' => 'mountPath', ],
                'readOnly' => [ 'type' => 'boolean', 'locationName' => 'readOnly', ],
            ],
        ],
        'Filter' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'operator' => [ 'type' => 'string', 'locationName' => 'operator', ],
                'values' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'ImageVolume' => [
            'type' => 'structure',
            'members' => [
                'imageUri' => [ 'type' => 'string', 'locationName' => 'imageUri', ],
                'mountPath' => [ 'type' => 'string', 'locationName' => 'mountPath', ],
            ],
        ],
        'InputContentBlock' => [
            'type' => 'structure',
            'members' => [
                'path' => [ 'type' => 'string', 'locationName' => 'path', ],
                'blob' => [ 'type' => 'string', 'locationName' => 'blob', ],
                'text' => [ 'type' => 'string', 'locationName' => 'text', ],
            ],
        ],
        'InvokeRuntimeBody' => [
            'type' => 'structure',
            'members' => [
                'anyField' => [ 'type' => 'object', 'locationName' => 'anyField', ],
            ],
        ],
        'LifecycleConfiguration' => [
            'type' => 'structure',
            'members' => [
                'persistent' => [ 'type' => 'boolean', 'locationName' => 'persistent', ],
                'maxLifeTime' => [ 'type' => 'integer', 'locationName' => 'maxLifeTime', ],
            ],
        ],
        'LifecycleView' => [
            'type' => 'structure',
            'members' => [
                'persistent' => [ 'type' => 'boolean', 'locationName' => 'persistent', ],
                'maxLifeTime' => [ 'type' => 'integer', 'locationName' => 'maxLifeTime', ],
            ],
        ],
        'LogConfiguration' => [
            'type' => 'structure',
            'members' => [
                'enabled' => [ 'type' => 'boolean', 'locationName' => 'enabled', ],
                'logsetId' => [ 'type' => 'string', 'locationName' => 'logsetId', ],
                'logtopicId' => [ 'type' => 'string', 'locationName' => 'logtopicId', ],
                'collectStandardOutput' => [ 'type' => 'boolean', 'locationName' => 'collectStandardOutput', ],
                'customFilePaths' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'NetworkConfiguration' => [
            'type' => 'structure',
            'members' => [
                'enablePublicNetwork' => [ 'type' => 'boolean', 'locationName' => 'enablePublicNetwork', ],
                'enableSandbox' => [ 'type' => 'boolean', 'locationName' => 'enableSandbox', ],
                'egressCidrs' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'NetworkView' => [
            'type' => 'structure',
            'members' => [
                'enablePublicNetwork' => [ 'type' => 'boolean', 'locationName' => 'enablePublicNetwork', ],
                'enableSandbox' => [ 'type' => 'boolean', 'locationName' => 'enableSandbox', ],
                'egressCidrs' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'PreheatedImageView' => [
            'type' => 'structure',
            'members' => [
                'imageId' => [ 'type' => 'string', 'locationName' => 'imageId', ],
                'imageUri' => [ 'type' => 'string', 'locationName' => 'imageUri', ],
                'imageDigest' => [ 'type' => 'string', 'locationName' => 'imageDigest', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'preheatState' => [ 'type' => 'string', 'locationName' => 'preheatState', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'ResourceConfiguration' => [
            'type' => 'structure',
            'members' => [
                'specification' =>  [ 'shape' => 'ResourceSpecification', ],
            ],
        ],
        'ResourceSpecification' => [
            'type' => 'structure',
            'members' => [
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
            ],
        ],
        'RuntimeEndpointInfo' => [
            'type' => 'structure',
            'members' => [
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'publicEndpoint' => [ 'type' => 'string', 'locationName' => 'publicEndpoint', ],
                'internalEndpoint' => [ 'type' => 'string', 'locationName' => 'internalEndpoint', ],
            ],
        ],
        'RuntimeSessionView' => [
            'type' => 'structure',
            'members' => [
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'RuntimeVersionView' => [
            'type' => 'structure',
            'members' => [
                'version' => [ 'type' => 'string', 'locationName' => 'version', ],
                'artifact' =>  [ 'shape' => 'ArtifactView', ],
                'network' =>  [ 'shape' => 'NetworkView', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'versionDescription' => [ 'type' => 'string', 'locationName' => 'versionDescription', ],
                'warmSession' => [ 'type' => 'integer', 'locationName' => 'warmSession', ],
                'maxSession' => [ 'type' => 'integer', 'locationName' => 'maxSession', ],
                'resource' =>  [ 'shape' => 'ResourceView', ],
                'protocol' => [ 'type' => 'string', 'locationName' => 'protocol', ],
                'lifecycle' =>  [ 'shape' => 'LifecycleView', ],
                'logConfigurationView' =>  [ 'shape' => 'LogConfigurationView', ],
                'envs' => [ 'type' => 'list', 'member' => [ 'shape' => 'Env', ], ],
                'fileSystem' =>  [ 'shape' => 'FileSystemView', ],
                'imageVolumes' => [ 'type' => 'list', 'member' => [ 'shape' => 'ImageVolume', ], ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'RuntimeView' => [
            'type' => 'structure',
            'members' => [
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'currentVersion' => [ 'type' => 'string', 'locationName' => 'currentVersion', ],
                'queriedVersion' => [ 'type' => 'string', 'locationName' => 'queriedVersion', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'versionView' =>  [ 'shape' => 'RuntimeVersionView', ],
                'apiKey' => [ 'type' => 'string', 'locationName' => 'apiKey', ],
                'roleName' => [ 'type' => 'string', 'locationName' => 'roleName', ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'Tag', ], ],
                'resourceGroupId' => [ 'type' => 'string', 'locationName' => 'resourceGroupId', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'updateTime' => [ 'type' => 'string', 'locationName' => 'updateTime', ],
            ],
        ],
        'SandboxDetailView' => [
            'type' => 'structure',
            'members' => [
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'buildId' => [ 'type' => 'string', 'locationName' => 'buildId', ],
                'image' =>  [ 'shape' => 'SandboxImageView', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
                'roleName' => [ 'type' => 'string', 'locationName' => 'roleName', ],
                'metadata' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxMetadataView', ], ],
                'networkConfiguration' =>  [ 'shape' => 'SandboxNetworkView', ],
                'imageVolumes' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxImageVolumeView', ], ],
                'logConfigurationView' =>  [ 'shape' => 'LogConfigurationView', ],
                'endpoint' => [ 'type' => 'string', 'locationName' => 'endpoint', ],
                'trafficAccessToken' => [ 'type' => 'string', 'locationName' => 'trafficAccessToken', ],
                'envdVersion' => [ 'type' => 'string', 'locationName' => 'envdVersion', ],
                'envdAccessToken' => [ 'type' => 'string', 'locationName' => 'envdAccessToken', ],
                'domain' => [ 'type' => 'string', 'locationName' => 'domain', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'startTime' => [ 'type' => 'string', 'locationName' => 'startTime', ],
                'endAt' => [ 'type' => 'string', 'locationName' => 'endAt', ],
                'failureReason' => [ 'type' => 'string', 'locationName' => 'failureReason', ],
            ],
        ],
        'SandboxImageVolumeView' => [
            'type' => 'structure',
            'members' => [
                'imageUri' => [ 'type' => 'string', 'locationName' => 'imageUri', ],
                'mountPath' => [ 'type' => 'string', 'locationName' => 'mountPath', ],
            ],
        ],
        'SandboxNetworkView' => [
            'type' => 'structure',
            'members' => [
                'allowInternetAccess' => [ 'type' => 'boolean', 'locationName' => 'allowInternetAccess', ],
                'allowOut' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'SandboxImageView' => [
            'type' => 'structure',
            'members' => [
                'imageUrl' => [ 'type' => 'string', 'locationName' => 'imageUrl', ],
                'command' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'args' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
            ],
        ],
        'SandboxMetadataView' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'SandboxEnv' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'SandboxEventView' => [
            'type' => 'structure',
            'members' => [
                'id' => [ 'type' => 'uuid', 'locationName' => 'id', ],
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
                'timestamp' => [ 'type' => 'string', 'locationName' => 'timestamp', ],
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
                'executionId' => [ 'type' => 'uuid', 'locationName' => 'executionId', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'buildId' => [ 'type' => 'string', 'locationName' => 'buildId', ],
            ],
        ],
        'SandboxImageConfiguration' => [
            'type' => 'structure',
            'members' => [
                'imageUrl' => [ 'type' => 'string', 'locationName' => 'imageUrl', ],
                'command' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'args' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
            ],
        ],
        'SandboxImageVolumeConfiguration' => [
            'type' => 'structure',
            'members' => [
                'imageUri' => [ 'type' => 'string', 'locationName' => 'imageUri', ],
                'mountPath' => [ 'type' => 'string', 'locationName' => 'mountPath', ],
            ],
        ],
        'SandboxMetricView' => [
            'type' => 'structure',
            'members' => [
                'sampleTimeUnixSeconds' => [ 'type' => 'long', 'locationName' => 'sampleTimeUnixSeconds', ],
                'cpuCores' => [ 'type' => 'integer', 'locationName' => 'cpuCores', ],
                'cpuUsagePercent' => [ 'type' => 'float', 'locationName' => 'cpuUsagePercent', ],
                'memoryUsed' => [ 'type' => 'long', 'locationName' => 'memoryUsed', ],
                'memoryMax' => [ 'type' => 'long', 'locationName' => 'memoryMax', ],
            ],
        ],
        'SandboxLatestMetricView' => [
            'type' => 'structure',
            'members' => [
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
                'metric' =>  [ 'shape' => 'SandboxMetricView', ],
            ],
        ],
        'SandboxLogView' => [
            'type' => 'structure',
            'members' => [
                'timestamp' => [ 'type' => 'string', 'locationName' => 'timestamp', ],
                'message' => [ 'type' => 'string', 'locationName' => 'message', ],
                'level' => [ 'type' => 'string', 'locationName' => 'level', ],
                'fields' => [ 'type' => 'map', 'key' => [ 'type' => 'string', ], 'value' => [ 'type' => 'string', ], ],
            ],
        ],
        'SandboxMetadata' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'SandboxNetworkConfiguration' => [
            'type' => 'structure',
            'members' => [
                'allowInternetAccess' => [ 'type' => 'boolean', 'locationName' => 'allowInternetAccess', ],
                'allowOut' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'SandboxNetworkUpdateConfiguration' => [
            'type' => 'structure',
            'members' => [
                'allowInternetAccess' => [ 'type' => 'boolean', 'locationName' => 'allowInternetAccess', ],
                'allowOut' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'SandboxView' => [
            'type' => 'structure',
            'members' => [
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'buildId' => [ 'type' => 'string', 'locationName' => 'buildId', ],
                'image' =>  [ 'shape' => 'SandboxImageView', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
                'roleName' => [ 'type' => 'string', 'locationName' => 'roleName', ],
                'metadata' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxMetadataView', ], ],
                'networkConfiguration' =>  [ 'shape' => 'SandboxNetworkView', ],
                'imageVolumes' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxImageVolumeView', ], ],
                'logConfigurationView' =>  [ 'shape' => 'LogConfigurationView', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'startTime' => [ 'type' => 'string', 'locationName' => 'startTime', ],
                'endAt' => [ 'type' => 'string', 'locationName' => 'endAt', ],
                'failureReason' => [ 'type' => 'string', 'locationName' => 'failureReason', ],
            ],
        ],
        'TagFilter' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'values' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'TeamView' => [
            'type' => 'structure',
            'members' => [
                'logConfiguration' =>  [ 'shape' => 'LogConfigurationView', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'apiKeyIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'TemplateBuildView' => [
            'type' => 'structure',
            'members' => [
                'buildId' => [ 'type' => 'string', 'locationName' => 'buildId', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'imageUrl' => [ 'type' => 'string', 'locationName' => 'imageUrl', ],
                'imageDigest' => [ 'type' => 'string', 'locationName' => 'imageDigest', ],
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'isDefault' => [ 'type' => 'boolean', 'locationName' => 'isDefault', ],
                'failureReason' => [ 'type' => 'string', 'locationName' => 'failureReason', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'updateTime' => [ 'type' => 'string', 'locationName' => 'updateTime', ],
                'finishTime' => [ 'type' => 'string', 'locationName' => 'finishTime', ],
            ],
        ],
        'TemplateView' => [
            'type' => 'structure',
            'members' => [
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'visibility' => [ 'type' => 'string', 'locationName' => 'visibility', ],
                'alias' => [ 'type' => 'string', 'locationName' => 'alias', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
                'defaultBuild' =>  [ 'shape' => 'TemplateBuildView', ],
                'buildCount' => [ 'type' => 'integer', 'locationName' => 'buildCount', ],
                'latestBuildState' => [ 'type' => 'string', 'locationName' => 'latestBuildState', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'updateTime' => [ 'type' => 'string', 'locationName' => 'updateTime', ],
            ],
        ],
        'ToolArguments' => [
            'type' => 'structure',
            'members' => [
                'clearContext' => [ 'type' => 'boolean', 'locationName' => 'clearContext', ],
                'code' => [ 'type' => 'string', 'locationName' => 'code', ],
                'command' => [ 'type' => 'string', 'locationName' => 'command', ],
                'content' => [ 'type' => 'list', 'member' => [ 'shape' => 'InputContentBlock', ], ],
                'directoryPath' => [ 'type' => 'string', 'locationName' => 'directoryPath', ],
                'language' => [ 'type' => 'string', 'locationName' => 'language', ],
                'path' => [ 'type' => 'string', 'locationName' => 'path', ],
                'paths' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'runtime' => [ 'type' => 'string', 'locationName' => 'runtime', ],
                'taskId' => [ 'type' => 'string', 'locationName' => 'taskId', ],
            ],
        ],
        'VersionSessionView' => [
            'type' => 'structure',
            'members' => [
                'version' => [ 'type' => 'string', 'locationName' => 'version', ],
                'sessionCount' => [ 'type' => 'integer', 'locationName' => 'sessionCount', ],
            ],
        ],
        'VpcConfiguration' => [
            'type' => 'structure',
            'members' => [
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'subnetIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'securityGroups' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'VpcSpec' => [
            'type' => 'structure',
            'members' => [
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'subnetId' => [ 'type' => 'string', 'locationName' => 'subnetId', ],
                'securityGroups' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'VpcView' => [
            'type' => 'structure',
            'members' => [
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'internalAccessDomain' => [ 'type' => 'string', 'locationName' => 'internalAccessDomain', ],
            ],
        ],
        'DescribeBrowserToolsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeBrowserToolsResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeBrowserToolSessionsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
            ],
        ],
        'DeleteBrowserToolRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
            ],
        ],
        'DescribeBrowserToolSessionsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeBrowserToolSessionsResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeBrowserToolsResultShape' => [
            'type' => 'structure',
            'members' => [
                'browserTools' => [ 'type' => 'list', 'member' => [ 'shape' => 'BrowserTool', ], ],
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
            ],
        ],
        'DeleteBrowserToolSessionResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DeleteBrowserToolResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'CreateBrowserToolResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateBrowserToolResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeBrowserToolsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'TagFilter', ], ],
                'resourceGroupIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteBrowserToolSessionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
            ],
        ],
        'CreateBrowserToolResultShape' => [
            'type' => 'structure',
            'members' => [
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
            ],
        ],
        'DescribeBrowserToolSessionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
            ],
        ],
        'DescribeBrowserToolResultShape' => [
            'type' => 'structure',
            'members' => [
                'browserTool' =>  [ 'shape' => 'BrowserTool', ],
            ],
        ],
        'DeleteBrowserToolResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateBrowserToolRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'resourceConfiguration' =>  [ 'shape' => 'ResourceConfiguration', ],
                'logConfiguration' =>  [ 'shape' => 'LogConfiguration', ],
                'authenticationType' => [ 'type' => 'string', 'locationName' => 'authenticationType', ],
                'networkConfiguration' => [ 'type' => 'string', 'locationName' => 'networkConfiguration', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'Tag', ], ],
                'resourceGroupId' => [ 'type' => 'string', 'locationName' => 'resourceGroupId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeBrowserToolSessionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeBrowserToolSessionResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateBrowserToolSessionResultShape' => [
            'type' => 'structure',
            'members' => [
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
            ],
        ],
        'CreateBrowserToolSessionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'persistent' => [ 'type' => 'boolean', 'locationName' => 'persistent', ],
                'maxLifeTime' => [ 'type' => 'integer', 'locationName' => 'maxLifeTime', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
            ],
        ],
        'DeleteBrowserToolSessionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeBrowserToolSessionsResultShape' => [
            'type' => 'structure',
            'members' => [
                'browserToolSessions' => [ 'type' => 'list', 'member' => [ 'shape' => 'BrowserToolSession', ], ],
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
            ],
        ],
        'DescribeBrowserToolSessionResultShape' => [
            'type' => 'structure',
            'members' => [
                'browserToolSession' =>  [ 'shape' => 'BrowserToolSession', ],
            ],
        ],
        'DescribeBrowserToolRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'browserToolId' => [ 'type' => 'string', 'locationName' => 'browserToolId', ],
            ],
        ],
        'CreateBrowserToolSessionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateBrowserToolSessionResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeBrowserToolResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeBrowserToolResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeRuntimeEndpointsResultShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeEndpoints' => [ 'type' => 'list', 'member' => [ 'shape' => 'RuntimeEndpointInfo', ], ],
            ],
        ],
        'DescribeRuntimeEndpointResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeRuntimeEndpointResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeRuntimeEndpointRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'DeleteRuntimeEndpointResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeRuntimeEndpointResultShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeEndpoint' =>  [ 'shape' => 'RuntimeEndpointInfo', ],
            ],
        ],
        'DescribeRuntimeEndpointsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeRuntimeEndpointsResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeRuntimeEndpointsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteRuntimeEndpointResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateRuntimeEndpointRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'CreateRuntimeEndpointResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateRuntimeEndpointResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateRuntimeEndpointResultShape' => [
            'type' => 'structure',
            'members' => [
                'publicEndpoint' => [ 'type' => 'string', 'locationName' => 'publicEndpoint', ],
                'internalEndpoint' => [ 'type' => 'string', 'locationName' => 'internalEndpoint', ],
            ],
        ],
        'DeleteRuntimeEndpointRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'IngestMetricsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'body' => [ 'type' => '', 'locationName' => 'body', ],
            ],
        ],
        'IngestMetricsResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'IngestLogsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'IngestTracesResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'IngestTracesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'IngestLogsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'body' => [ 'type' => '', 'locationName' => 'body', ],
            ],
        ],
        'IngestTracesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'body' => [ 'type' => '', 'locationName' => 'body', ],
            ],
        ],
        'IngestMetricsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'IngestLogsResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribePreheatedImagesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribePreheatedImagesResultShape', ],
            ],
        ],
        'DeletePreheatedImageRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'imageId' => [ 'type' => 'string', 'locationName' => 'imageId', ],
            ],
        ],
        'PreheatImageResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'PreheatImageResultShape', ],
            ],
        ],
        'UpdatePreheatedImageResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribePreheatedImagesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribePreheatedImageRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'imageId' => [ 'type' => 'string', 'locationName' => 'imageId', ],
            ],
        ],
        'DescribePreheatedImageResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribePreheatedImageResultShape', ],
            ],
        ],
        'PreheatImageRequestShape' => [
            'type' => 'structure',
            'members' => [
                'imageUri' => [ 'type' => 'string', 'locationName' => 'imageUri', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeletePreheatedImageResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'PreheatImageResultShape' => [
            'type' => 'structure',
            'members' => [
                'imageId' => [ 'type' => 'string', 'locationName' => 'imageId', ],
            ],
        ],
        'UpdatePreheatedImageRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'imageId' => [ 'type' => 'string', 'locationName' => 'imageId', ],
            ],
        ],
        'DescribePreheatedImageResultShape' => [
            'type' => 'structure',
            'members' => [
                'preheatedImage' =>  [ 'shape' => 'PreheatedImageView', ],
            ],
        ],
        'DescribePreheatedImagesResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'preheatedImages' => [ 'type' => 'list', 'member' => [ 'shape' => 'PreheatedImageView', ], ],
            ],
        ],
        'UpdatePreheatedImageResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DeletePreheatedImageResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteRuntimeSessionResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'GetRuntimeSessionsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'GetRuntimeSessionsResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateRuntimeRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'artifactConfiguration' =>  [ 'shape' => 'ArtifactConfiguration', ],
                'warmSession' => [ 'type' => 'integer', 'locationName' => 'warmSession', ],
                'maxSession' => [ 'type' => 'integer', 'locationName' => 'maxSession', ],
                'resourceConfiguration' =>  [ 'shape' => 'ResourceConfiguration', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'authorizerConfiguration' =>  [ 'shape' => 'AuthorizerConfiguration', ],
                'lifecycleConfiguration' =>  [ 'shape' => 'LifecycleConfiguration', ],
                'logConfiguration' =>  [ 'shape' => 'LogConfiguration', ],
                'networkConfiguration' =>  [ 'shape' => 'NetworkConfiguration', ],
                'roleName' => [ 'type' => 'string', 'locationName' => 'roleName', ],
                'envs' => [ 'type' => 'list', 'member' => [ 'shape' => 'EnvConfiguration', ], ],
                'fileSystemConfiguration' =>  [ 'shape' => 'FileSystemConfiguration', ],
                'imageVolumes' => [ 'type' => 'list', 'member' => [ 'shape' => 'ImageVolume', ], ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'Tag', ], ],
                'resourceGroupId' => [ 'type' => 'string', 'locationName' => 'resourceGroupId', ],
                'protocol' => [ 'type' => 'string', 'locationName' => 'protocol', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'UpdateRuntimeAttributesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'UpdateRuntimeAttributesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeRuntimeSessionsByVersionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeRuntimeSessionsByVersionResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'UpdateRuntimeAttributesResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'ModifyRuntimeVersionResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeRuntimesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'TagFilter', ], ],
                'resourceGroupIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteRuntimeSessionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'version' => [ 'type' => 'string', 'locationName' => 'version', ],
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
            ],
        ],
        'DescribeRuntimeResultShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeView' =>  [ 'shape' => 'RuntimeView', ],
            ],
        ],
        'UpdateRuntimeResultShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'runtimeVersion' => [ 'type' => 'string', 'locationName' => 'runtimeVersion', ],
            ],
        ],
        'DeleteRuntimeVersionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'GetRuntimeSessionsResultShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'totalSession' => [ 'type' => 'integer', 'locationName' => 'totalSession', ],
                'versionSessions' => [ 'type' => 'list', 'member' => [ 'shape' => 'VersionSessionView', ], ],
            ],
        ],
        'UpdateRuntimeRequestShape' => [
            'type' => 'structure',
            'members' => [
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'authorizerConfiguration' =>  [ 'shape' => 'AuthorizerConfiguration', ],
                'artifactConfiguration' =>  [ 'shape' => 'ArtifactConfiguration', ],
                'networkConfiguration' =>  [ 'shape' => 'NetworkConfiguration', ],
                'warmSession' => [ 'type' => 'integer', 'locationName' => 'warmSession', ],
                'maxSession' => [ 'type' => 'integer', 'locationName' => 'maxSession', ],
                'resourceConfiguration' =>  [ 'shape' => 'ResourceConfiguration', ],
                'roleName' => [ 'type' => 'string', 'locationName' => 'roleName', ],
                'envs' => [ 'type' => 'list', 'member' => [ 'shape' => 'EnvConfiguration', ], ],
                'fileSystemConfiguration' =>  [ 'shape' => 'FileSystemConfiguration', ],
                'imageVolumes' => [ 'type' => 'list', 'member' => [ 'shape' => 'ImageVolume', ], ],
                'lifecycleConfiguration' =>  [ 'shape' => 'LifecycleConfiguration', ],
                'logConfiguration' =>  [ 'shape' => 'LogConfiguration', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'ModifyRuntimeVersionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'version' => [ 'type' => 'string', 'locationName' => 'version', ],
            ],
        ],
        'DescribeRuntimeVersionsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'CreateRuntimeResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateRuntimeResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'ModifyRuntimeVersionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeRuntimeSessionsByVersionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'version' => [ 'type' => 'string', 'locationName' => 'version', ],
            ],
        ],
        'DescribeRuntimeRequestShape' => [
            'type' => 'structure',
            'members' => [
                'version' => [ 'type' => 'string', 'locationName' => 'version', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'CreateRuntimeResultShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'runtimeVersion' => [ 'type' => 'string', 'locationName' => 'runtimeVersion', ],
            ],
        ],
        'DescribeRuntimeVersionsResultShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'runtimeVersionViews' => [ 'type' => 'list', 'member' => [ 'shape' => 'RuntimeVersionView', ], ],
            ],
        ],
        'UpdateRuntimeResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'UpdateRuntimeResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeRuntimeVersionsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeRuntimeVersionsResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeRuntimesResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'runtimes' => [ 'type' => 'list', 'member' => [ 'shape' => 'RuntimeView', ], ],
            ],
        ],
        'DescribeRuntimeSessionsByVersionResultShape' => [
            'type' => 'structure',
            'members' => [
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'version' => [ 'type' => 'string', 'locationName' => 'version', ],
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'sessionInfos' => [ 'type' => 'list', 'member' => [ 'shape' => 'RuntimeSessionView', ], ],
            ],
        ],
        'DeleteRuntimeResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeRuntimesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeRuntimesResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteRuntimeResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DeleteRuntimeVersionResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DeleteRuntimeRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'DeleteRuntimeSessionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DeleteRuntimeSessionResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteRuntimeVersionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
                'version' => [ 'type' => 'string', 'locationName' => 'version', ],
            ],
        ],
        'DescribeRuntimeResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeRuntimeResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'GetRuntimeSessionsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'runtimeId' => [ 'type' => 'string', 'locationName' => 'runtimeId', ],
            ],
        ],
        'DescribeSandboxMetricsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'fromTime' => [ 'type' => 'long', 'locationName' => 'fromTime', ],
                'toTime' => [ 'type' => 'long', 'locationName' => 'toTime', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
            ],
        ],
        'DescribeSandboxesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'order' => [ 'type' => 'string', 'locationName' => 'order', ],
                'startedAfter' => [ 'type' => 'string', 'locationName' => 'startedAfter', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'states' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'metadata' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxMetadata', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeSandboxesMetricsResultShape' => [
            'type' => 'structure',
            'members' => [
                'metrics' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxLatestMetricView', ], ],
            ],
        ],
        'DescribeSandboxEventsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeSandboxEventsResultShape', ],
            ],
        ],
        'DescribeSandboxesEventsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'orderAsc' => [ 'type' => 'boolean', 'locationName' => 'orderAsc', ],
                'types' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'SetSandboxTimeoutResultShape' => [
            'type' => 'structure',
            'members' => [
                'endAt' => [ 'type' => 'string', 'locationName' => 'endAt', ],
            ],
        ],
        'UpdateSandboxNetworkResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeSandboxesMetricsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeSandboxesMetricsResultShape', ],
            ],
        ],
        'UpdateSandboxNetworkRequestShape' => [
            'type' => 'structure',
            'members' => [
                'networkConfiguration' =>  [ 'shape' => 'SandboxNetworkUpdateConfiguration', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
            ],
        ],
        'DescribeSandboxesResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'sandboxes' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxView', ], ],
            ],
        ],
        'DescribeSandboxMetricsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeSandboxMetricsResultShape', ],
            ],
        ],
        'DescribeSandboxesEventsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeSandboxesEventsResultShape', ],
            ],
        ],
        'SetSandboxTimeoutResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'SetSandboxTimeoutResultShape', ],
            ],
        ],
        'DescribeSandboxesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeSandboxesResultShape', ],
            ],
        ],
        'DescribeSandboxLogsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeSandboxLogsResultShape', ],
            ],
        ],
        'DescribeSandboxMetricsResultShape' => [
            'type' => 'structure',
            'members' => [
                'metrics' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxMetricView', ], ],
            ],
        ],
        'DescribeSandboxResultShape' => [
            'type' => 'structure',
            'members' => [
                'sandboxDetailView' =>  [ 'shape' => 'SandboxDetailView', ],
            ],
        ],
        'DescribeSandboxEventsResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'events' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxEventView', ], ],
            ],
        ],
        'DeleteSandboxRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
            ],
        ],
        'DescribeSandboxResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeSandboxResultShape', ],
            ],
        ],
        'DescribeSandboxEventsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'orderAsc' => [ 'type' => 'boolean', 'locationName' => 'orderAsc', ],
                'types' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
            ],
        ],
        'DescribeSandboxRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
            ],
        ],
        'DescribeSandboxLogsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'cursor' => [ 'type' => 'long', 'locationName' => 'cursor', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'direction' => [ 'type' => 'string', 'locationName' => 'direction', ],
                'level' => [ 'type' => 'string', 'locationName' => 'level', ],
                'search' => [ 'type' => 'string', 'locationName' => 'search', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
            ],
        ],
        'SandboxCreateResult' => [
            'type' => 'structure',
            'members' => [
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'trafficAccessToken' => [ 'type' => 'string', 'locationName' => 'trafficAccessToken', ],
                'envdVersion' => [ 'type' => 'string', 'locationName' => 'envdVersion', ],
                'envdAccessToken' => [ 'type' => 'string', 'locationName' => 'envdAccessToken', ],
                'domain' => [ 'type' => 'string', 'locationName' => 'domain', ],
            ],
        ],
        'DescribeSandboxLogsResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'logs' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxLogView', ], ],
            ],
        ],
        'DescribeSandboxesEventsResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'events' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxEventView', ], ],
            ],
        ],
        'UpdateSandboxNetworkResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DeleteSandboxResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'CreateSandboxRequestShape' => [
            'type' => 'structure',
            'members' => [
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'imageConfiguration' =>  [ 'shape' => 'SandboxImageConfiguration', ],
                'timeout' => [ 'type' => 'long', 'locationName' => 'timeout', ],
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
                'metadata' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxMetadata', ], ],
                'envs' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxEnv', ], ],
                'roleName' => [ 'type' => 'string', 'locationName' => 'roleName', ],
                'networkConfiguration' =>  [ 'shape' => 'SandboxNetworkConfiguration', ],
                'imageVolumes' => [ 'type' => 'list', 'member' => [ 'shape' => 'SandboxImageVolumeConfiguration', ], ],
                'logConfiguration' =>  [ 'shape' => 'LogConfiguration', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeSandboxesMetricsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'sandboxIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteSandboxResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateSandboxResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'CreateSandboxResultShape', ],
            ],
        ],
        'SetSandboxTimeoutRequestShape' => [
            'type' => 'structure',
            'members' => [
                'timeout' => [ 'type' => 'long', 'locationName' => 'timeout', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'sandboxId' => [ 'type' => 'string', 'locationName' => 'sandboxId', ],
            ],
        ],
        'CreateSandboxResultShape' => [
            'type' => 'structure',
            'members' => [
                'sandboxCreateResult' =>  [ 'shape' => 'SandboxCreateResult', ],
            ],
        ],
        'DescribeApiKeysRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'CreateTeamResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'CreateTeamResultShape', ],
            ],
        ],
        'DescribeApiKeyRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'apiKeyId' => [ 'type' => 'string', 'locationName' => 'apiKeyId', ],
            ],
        ],
        'DescribeTeamsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'UpdateTeamResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteTeamRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
            ],
        ],
        'UpdateApiKeyRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'apiKeyId' => [ 'type' => 'string', 'locationName' => 'apiKeyId', ],
            ],
        ],
        'DescribeTeamRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
            ],
        ],
        'CreateTeamResultShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'apiKeyId' => [ 'type' => 'string', 'locationName' => 'apiKeyId', ],
                'apiKey' => [ 'type' => 'string', 'locationName' => 'apiKey', ],
            ],
        ],
        'DeleteTeamResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateTeamRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'logConfiguration' =>  [ 'shape' => 'LogConfiguration', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteTeamResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeTeamsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeTeamsResultShape', ],
            ],
        ],
        'UpdateApiKeyResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'CreateApiKeyRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeApiKeyResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeApiKeyResultShape', ],
            ],
        ],
        'DescribeTeamResultShape' => [
            'type' => 'structure',
            'members' => [
                'teamView' =>  [ 'shape' => 'TeamView', ],
            ],
        ],
        'DescribeApiKeysResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeApiKeysResultShape', ],
            ],
        ],
        'DeleteApiKeyResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeApiKeysResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'apiKeys' => [ 'type' => 'list', 'member' => [ 'shape' => 'ApiKeyView', ], ],
            ],
        ],
        'UpdateTeamRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'logConfiguration' =>  [ 'shape' => 'LogConfiguration', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
            ],
        ],
        'DescribeTeamResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeTeamResultShape', ],
            ],
        ],
        'DescribeTeamsResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'teams' => [ 'type' => 'list', 'member' => [ 'shape' => 'TeamView', ], ],
            ],
        ],
        'CreateApiKeyResultShape' => [
            'type' => 'structure',
            'members' => [
                'apiKeyId' => [ 'type' => 'string', 'locationName' => 'apiKeyId', ],
                'apiKey' => [ 'type' => 'string', 'locationName' => 'apiKey', ],
            ],
        ],
        'UpdateTeamResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'UpdateApiKeyResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeApiKeyResultShape' => [
            'type' => 'structure',
            'members' => [
                'apiKeyView' =>  [ 'shape' => 'ApiKeyView', ],
            ],
        ],
        'DeleteApiKeyResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateApiKeyResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'CreateApiKeyResultShape', ],
            ],
        ],
        'DeleteApiKeyRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'apiKeyId' => [ 'type' => 'string', 'locationName' => 'apiKeyId', ],
            ],
        ],
        'DescribeTemplatesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeTemplatesResultShape', ],
            ],
        ],
        'DescribeTemplatesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'CreateTemplateResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'CreateTemplateResultShape', ],
            ],
        ],
        'DescribeTemplateBuildsResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'builds' => [ 'type' => 'list', 'member' => [ 'shape' => 'TemplateBuildView', ], ],
            ],
        ],
        'CreateTemplateResultShape' => [
            'type' => 'structure',
            'members' => [
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'buildId' => [ 'type' => 'string', 'locationName' => 'buildId', ],
            ],
        ],
        'DescribeTemplateBuildResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeTemplateBuildResultShape', ],
            ],
        ],
        'DescribeTemplateBuildsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeTemplateBuildsResultShape', ],
            ],
        ],
        'UpdateTemplateResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeTemplateRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'CreateTemplateRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'UpdateTemplateRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'cpu' => [ 'type' => 'float', 'locationName' => 'cpu', ],
                'memory' => [ 'type' => 'float', 'locationName' => 'memory', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteTemplateResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeTemplateResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeTemplateResultShape', ],
            ],
        ],
        'CreateTemplateBuildResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'CreateTemplateBuildRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'imageUrl' => [ 'type' => 'string', 'locationName' => 'imageUrl', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'buildId' => [ 'type' => 'string', 'locationName' => 'buildId', ],
            ],
        ],
        'CreateTemplateBuildResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeTemplateBuildsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'states' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'onlyDefault' => [ 'type' => 'boolean', 'locationName' => 'onlyDefault', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteTemplateRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'UpdateTemplateResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeTemplateBuildResultShape' => [
            'type' => 'structure',
            'members' => [
                'build' =>  [ 'shape' => 'TemplateBuildView', ],
            ],
        ],
        'DeleteTemplateResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeTemplateBuildRequestShape' => [
            'type' => 'structure',
            'members' => [
                'teamId' => [ 'type' => 'string', 'locationName' => 'teamId', ],
                'templateId' => [ 'type' => 'string', 'locationName' => 'templateId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'buildId' => [ 'type' => 'string', 'locationName' => 'buildId', ],
            ],
        ],
        'DescribeTemplateResultShape' => [
            'type' => 'structure',
            'members' => [
                'templateView' =>  [ 'shape' => 'TemplateView', ],
                'builds' => [ 'type' => 'list', 'member' => [ 'shape' => 'TemplateBuildView', ], ],
                'buildCount' => [ 'type' => 'integer', 'locationName' => 'buildCount', ],
            ],
        ],
        'DescribeTemplatesResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'templates' => [ 'type' => 'list', 'member' => [ 'shape' => 'TemplateView', ], ],
            ],
        ],
        'DescribeCodeInterpretersResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeCodeInterpretersResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeCodeInterpreterSessionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeCodeInterpreterSessionResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteCodeInterpreterSessionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
            ],
        ],
        'CreateCodeInterpreterRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'roleName' => [ 'type' => 'string', 'locationName' => 'roleName', ],
                'resourceConfiguration' =>  [ 'shape' => 'ResourceConfiguration', ],
                'logConfiguration' =>  [ 'shape' => 'LogConfiguration', ],
                'authenticationType' => [ 'type' => 'string', 'locationName' => 'authenticationType', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'networkConfiguration' => [ 'type' => 'string', 'locationName' => 'networkConfiguration', ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'Tag', ], ],
                'resourceGroupId' => [ 'type' => 'string', 'locationName' => 'resourceGroupId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteCodeInterpreterRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
            ],
        ],
        'CreateCodeInterpreterResultShape' => [
            'type' => 'structure',
            'members' => [
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
            ],
        ],
        'CreateCodeInterpreterSessionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'persistent' => [ 'type' => 'boolean', 'locationName' => 'persistent', ],
                'maxLifeTime' => [ 'type' => 'integer', 'locationName' => 'maxLifeTime', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
            ],
        ],
        'CreateCodeInterpreterResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateCodeInterpreterResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateCodeInterpreterSessionResultShape' => [
            'type' => 'structure',
            'members' => [
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
            ],
        ],
        'DescribeCodeInterpreterResultShape' => [
            'type' => 'structure',
            'members' => [
                'codeInterpreter' =>  [ 'shape' => 'CodeInterpreter', ],
            ],
        ],
        'DeleteCodeInterpreterSessionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeCodeInterpretersRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'TagFilter', ], ],
                'resourceGroupIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeCodeInterpreterSessionsResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'codeInterpreterSessions' => [ 'type' => 'list', 'member' => [ 'shape' => 'CodeInterpreterSession', ], ],
            ],
        ],
        'DescribeCodeInterpreterSessionResultShape' => [
            'type' => 'structure',
            'members' => [
                'codeInterpreterSession' =>  [ 'shape' => 'CodeInterpreterSession', ],
            ],
        ],
        'DeleteCodeInterpreterResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeCodeInterpreterSessionsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
            ],
        ],
        'DeleteCodeInterpreterResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeCodeInterpretersResultShape' => [
            'type' => 'structure',
            'members' => [
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
                'codeInterpreters' => [ 'type' => 'list', 'member' => [ 'shape' => 'CodeInterpreter', ], ],
            ],
        ],
        'DescribeCodeInterpreterSessionsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeCodeInterpreterSessionsResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeCodeInterpreterSessionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
                'sessionId' => [ 'type' => 'string', 'locationName' => 'sessionId', ],
            ],
        ],
        'DescribeCodeInterpreterRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'codeInterpreterId' => [ 'type' => 'string', 'locationName' => 'codeInterpreterId', ],
            ],
        ],
        'DescribeCodeInterpreterResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeCodeInterpreterResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteCodeInterpreterSessionResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'CreateCodeInterpreterSessionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateCodeInterpreterSessionResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
    ],
];
