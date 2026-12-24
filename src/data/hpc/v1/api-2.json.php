<?php
// This file was auto-generated
return [
//    'version' => '',
    'metadata' =>
    [
//        'apiVersion' => '',
//        'endpointPrefix' => 'hpc',
        'protocol' => 'json',
//        'serviceFullName' => 'hpc',
//        'serviceId' => 'hpc',
    ],
    'operations' => [
        'DescribeDiagnosticResults' => [
            'name' => 'DescribeDiagnosticResults',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/diagnosis',
            ],
            'input' => [ 'shape' => 'DescribeDiagnosticResultsRequestShape', ],
            'output' => [ 'shape' => 'DescribeDiagnosticResultsResponseShape', ],
        ],
        'CreateDiagnosticTask' => [
            'name' => 'CreateDiagnosticTask',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/diagnosis',
            ],
            'input' => [ 'shape' => 'CreateDiagnosticTaskRequestShape', ],
            'output' => [ 'shape' => 'CreateDiagnosticTaskResponseShape', ],
        ],
        'DescribeDiagnosticResult' => [
            'name' => 'DescribeDiagnosticResult',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/diagnosis/{diagnosticId}',
            ],
            'input' => [ 'shape' => 'DescribeDiagnosticResultRequestShape', ],
            'output' => [ 'shape' => 'DescribeDiagnosticResultResponseShape', ],
        ],
        'DeleteDiagnosticTask' => [
            'name' => 'DeleteDiagnosticTask',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/diagnosis/{diagnosticId}',
            ],
            'input' => [ 'shape' => 'DeleteDiagnosticTaskRequestShape', ],
            'output' => [ 'shape' => 'DeleteDiagnosticTaskResponseShape', ],
        ],
        'DescribeHPCAssistantAgents' => [
            'name' => 'DescribeHPCAssistantAgents',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/hpcassistantagents',
            ],
            'input' => [ 'shape' => 'DescribeHPCAssistantAgentsRequestShape', ],
            'output' => [ 'shape' => 'DescribeHPCAssistantAgentsResponseShape', ],
        ],
        'DeleteHpcNetDiagnose' => [
            'name' => 'DeleteHpcNetDiagnose',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/hpcNetDiagnose/{hpcNetworkDiagnoseId}',
            ],
            'input' => [ 'shape' => 'DeleteHpcNetDiagnoseRequestShape', ],
            'output' => [ 'shape' => 'DeleteHpcNetDiagnoseResponseShape', ],
        ],
        'DescribeHpcNetDiagnoses' => [
            'name' => 'DescribeHpcNetDiagnoses',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/hpcNetDiagnose/',
            ],
            'input' => [ 'shape' => 'DescribeHpcNetDiagnosesRequestShape', ],
            'output' => [ 'shape' => 'DescribeHpcNetDiagnosesResponseShape', ],
        ],
        'CreateHpcNetDiagnose' => [
            'name' => 'CreateHpcNetDiagnose',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/hpcNetDiagnose/',
            ],
            'input' => [ 'shape' => 'CreateHpcNetDiagnoseRequestShape', ],
            'output' => [ 'shape' => 'CreateHpcNetDiagnoseResponseShape', ],
        ],
        'DescribeInstanceTypes' => [
            'name' => 'DescribeInstanceTypes',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/instanceTypes',
            ],
            'input' => [ 'shape' => 'DescribeInstanceTypesRequestShape', ],
            'output' => [ 'shape' => 'DescribeInstanceTypesResponseShape', ],
        ],
        'DescribeInstances' => [
            'name' => 'DescribeInstances',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/baremetals',
            ],
            'input' => [ 'shape' => 'DescribeInstancesRequestShape', ],
            'output' => [ 'shape' => 'DescribeInstancesResponseShape', ],
        ],
        'CreateInstances' => [
            'name' => 'CreateInstances',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals',
            ],
            'input' => [ 'shape' => 'CreateInstancesRequestShape', ],
            'output' => [ 'shape' => 'CreateInstancesResponseShape', ],
        ],
        'DescribeInstanceTaskProgresses' => [
            'name' => 'DescribeInstanceTaskProgresses',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals:describeTaskProgresses',
            ],
            'input' => [ 'shape' => 'DescribeInstanceTaskProgressesRequestShape', ],
            'output' => [ 'shape' => 'DescribeInstanceTaskProgressesResponseShape', ],
        ],
        'DescribeInstance' => [
            'name' => 'DescribeInstance',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}',
            ],
            'input' => [ 'shape' => 'DescribeInstanceRequestShape', ],
            'output' => [ 'shape' => 'DescribeInstanceResponseShape', ],
        ],
        'StartInstance' => [
            'name' => 'StartInstance',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:startInstance',
            ],
            'input' => [ 'shape' => 'StartInstanceRequestShape', ],
            'output' => [ 'shape' => 'StartInstanceResponseShape', ],
        ],
        'StopInstance' => [
            'name' => 'StopInstance',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:stopInstance',
            ],
            'input' => [ 'shape' => 'StopInstanceRequestShape', ],
            'output' => [ 'shape' => 'StopInstanceResponseShape', ],
        ],
        'RebootInstance' => [
            'name' => 'RebootInstance',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:rebootInstance',
            ],
            'input' => [ 'shape' => 'RebootInstanceRequestShape', ],
            'output' => [ 'shape' => 'RebootInstanceResponseShape', ],
        ],
        'RebuildInstance' => [
            'name' => 'RebuildInstance',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:rebuildInstance',
            ],
            'input' => [ 'shape' => 'RebuildInstanceRequestShape', ],
            'output' => [ 'shape' => 'RebuildInstanceResponseShape', ],
        ],
        'RecoverInstance' => [
            'name' => 'RecoverInstance',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:recoverInstance',
            ],
            'input' => [ 'shape' => 'RecoverInstanceRequestShape', ],
            'output' => [ 'shape' => 'RecoverInstanceResponseShape', ],
        ],
        'ModifyInstancePassword' => [
            'name' => 'ModifyInstancePassword',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:modifyInstancePassword',
            ],
            'input' => [ 'shape' => 'ModifyInstancePasswordRequestShape', ],
            'output' => [ 'shape' => 'ModifyInstancePasswordResponseShape', ],
        ],
        'AssociateElasticIp' => [
            'name' => 'AssociateElasticIp',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:associateElasticIp',
            ],
            'input' => [ 'shape' => 'AssociateElasticIpRequestShape', ],
            'output' => [ 'shape' => 'AssociateElasticIpResponseShape', ],
        ],
        'DisassociateElasticIp' => [
            'name' => 'DisassociateElasticIp',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:disassociateElasticIp',
            ],
            'input' => [ 'shape' => 'DisassociateElasticIpRequestShape', ],
            'output' => [ 'shape' => 'DisassociateElasticIpResponseShape', ],
        ],
        'ModifyInstanceAttribute' => [
            'name' => 'ModifyInstanceAttribute',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals/{instanceId}:modifyInstanceAttribute',
            ],
            'input' => [ 'shape' => 'ModifyInstanceAttributeRequestShape', ],
            'output' => [ 'shape' => 'ModifyInstanceAttributeResponseShape', ],
        ],
        'DescribeChargeDuration' => [
            'name' => 'DescribeChargeDuration',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/baremetals:describeChargeDuration',
            ],
            'input' => [ 'shape' => 'DescribeChargeDurationRequestShape', ],
            'output' => [ 'shape' => 'DescribeChargeDurationResponseShape', ],
        ],
        'ExportInstancesData' => [
            'name' => 'ExportInstancesData',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/baremetals:exportInstancesData',
            ],
            'input' => [ 'shape' => 'ExportInstancesDataRequestShape', ],
            'output' => [ 'shape' => 'ExportInstancesDataResponseShape', ],
        ],
        'DescribeBillingInstances' => [
            'name' => 'DescribeBillingInstances',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/describeBillingInstances',
            ],
            'input' => [ 'shape' => 'DescribeBillingInstancesRequestShape', ],
            'output' => [ 'shape' => 'DescribeBillingInstancesResponseShape', ],
        ],
        'DescribeKeypairs' => [
            'name' => 'DescribeKeypairs',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/keypairs',
            ],
            'input' => [ 'shape' => 'DescribeKeypairsRequestShape', ],
            'output' => [ 'shape' => 'DescribeKeypairsResponseShape', ],
        ],
        'CreateKeypair' => [
            'name' => 'CreateKeypair',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/keypairs',
            ],
            'input' => [ 'shape' => 'CreateKeypairRequestShape', ],
            'output' => [ 'shape' => 'CreateKeypairResponseShape', ],
        ],
        'ImportKeypair' => [
            'name' => 'ImportKeypair',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/keypairs:import',
            ],
            'input' => [ 'shape' => 'ImportKeypairRequestShape', ],
            'output' => [ 'shape' => 'ImportKeypairResponseShape', ],
        ],
        'DeleteKeypair' => [
            'name' => 'DeleteKeypair',
            'http' => [
                'method' => 'DELETE',
                'requestUri' => '/v1/regions/{regionId}/keypairs/{keyName}',
            ],
            'input' => [ 'shape' => 'DeleteKeypairRequestShape', ],
            'output' => [ 'shape' => 'DeleteKeypairResponseShape', ],
        ],
        'AttachKeypair' => [
            'name' => 'AttachKeypair',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/keypairs/{keyName}:attach',
            ],
            'input' => [ 'shape' => 'AttachKeypairRequestShape', ],
            'output' => [ 'shape' => 'AttachKeypairResponseShape', ],
        ],
        'DetachKeypair' => [
            'name' => 'DetachKeypair',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/keypairs/{keyName}:detach',
            ],
            'input' => [ 'shape' => 'DetachKeypairRequestShape', ],
            'output' => [ 'shape' => 'DetachKeypairResponseShape', ],
        ],
        'DescribeNetworkTopology' => [
            'name' => 'DescribeNetworkTopology',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/network:describeNetworkTopology',
            ],
            'input' => [ 'shape' => 'DescribeNetworkTopologyRequestShape', ],
            'output' => [ 'shape' => 'DescribeNetworkTopologyResponseShape', ],
        ],
        'DescribeNetworkRelationship' => [
            'name' => 'DescribeNetworkRelationship',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/network:describeNetworkRelationship',
            ],
            'input' => [ 'shape' => 'DescribeNetworkRelationshipRequestShape', ],
            'output' => [ 'shape' => 'DescribeNetworkRelationshipResponseShape', ],
        ],
        'DescribeCommunicationRange' => [
            'name' => 'DescribeCommunicationRange',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/network:describeCommunicationRange',
            ],
            'input' => [ 'shape' => 'DescribeCommunicationRangeRequestShape', ],
            'output' => [ 'shape' => 'DescribeCommunicationRangeResponseShape', ],
        ],
        'CreateSecondaryCidr' => [
            'name' => 'CreateSecondaryCidr',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/network/{instanceId}:createSecondaryCidr',
            ],
            'input' => [ 'shape' => 'CreateSecondaryCidrRequestShape', ],
            'output' => [ 'shape' => 'CreateSecondaryCidrResponseShape', ],
        ],
        'DescribePackages' => [
            'name' => 'DescribePackages',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/packages',
            ],
            'input' => [ 'shape' => 'DescribePackagesRequestShape', ],
            'output' => [ 'shape' => 'DescribePackagesResponseShape', ],
        ],
        'DescribePackage' => [
            'name' => 'DescribePackage',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/packages/{packageId}',
            ],
            'input' => [ 'shape' => 'DescribePackageRequestShape', ],
            'output' => [ 'shape' => 'DescribePackageResponseShape', ],
        ],
        'TaskFinished' => [
            'name' => 'TaskFinished',
            'http' => [
                'method' => 'PUT',
                'requestUri' => '/v1/pipelinetasks/{taskID}:finished',
            ],
            'input' => [ 'shape' => 'TaskFinishedRequestShape', ],
            'output' => [ 'shape' => 'TaskFinishedResponseShape', ],
        ],
        'TaskHeartbeat' => [
            'name' => 'TaskHeartbeat',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/pipelinetasks/{taskID}:heartbeat',
            ],
            'input' => [ 'shape' => 'TaskHeartbeatRequestShape', ],
            'output' => [ 'shape' => 'TaskHeartbeatResponseShape', ],
        ],
        'DescribeTasks' => [
            'name' => 'DescribeTasks',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/resources/{resourceID}/pipelinetasks',
            ],
            'input' => [ 'shape' => 'DescribeTasksRequestShape', ],
            'output' => [ 'shape' => 'DescribeTasksResponseShape', ],
        ],
        'DescribeQuota' => [
            'name' => 'DescribeQuota',
            'http' => [
                'method' => 'GET',
                'requestUri' => '/v1/regions/{regionId}/quotas:describeQuota',
            ],
            'input' => [ 'shape' => 'DescribeQuotaRequestShape', ],
            'output' => [ 'shape' => 'DescribeQuotaResponseShape', ],
        ],
        'CreateWebTerminalSession' => [
            'name' => 'CreateWebTerminalSession',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/webterminalsessions',
            ],
            'input' => [ 'shape' => 'CreateWebTerminalSessionRequestShape', ],
            'output' => [ 'shape' => 'CreateWebTerminalSessionResponseShape', ],
        ],
        'DescribeAvailableClusters' => [
            'name' => 'DescribeAvailableClusters',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/regions/{regionId}/clusters',
            ],
            'input' => [ 'shape' => 'DescribeAvailableClustersRequestShape', ],
            'output' => [ 'shape' => 'DescribeAvailableClustersResponseShape', ],
        ],
        'EventRemoteWrite' => [
            'name' => 'EventRemoteWrite',
            'http' => [
                'method' => 'POST',
                'requestUri' => '/v1/writeevents',
            ],
            'input' => [ 'shape' => 'EventRemoteWriteRequestShape', ],
            'output' => [ 'shape' => 'EventRemoteWriteResponseShape', ],
        ],
    ],
    'shapes' => [
        'BillingInstance' => [
            'type' => 'structure',
            'members' => [
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
                'pin' => [ 'type' => 'string', 'locationName' => 'pin', ],
                'launchTime' => [ 'type' => 'string', 'locationName' => 'launchTime', ],
                'status' => [ 'type' => 'integer', 'locationName' => 'status', ],
            ],
        ],
        'BindInfo' => [
            'type' => 'structure',
            'members' => [
                'resourceId' => [ 'type' => 'string', 'locationName' => 'resourceId', ],
                'resourceName' => [ 'type' => 'string', 'locationName' => 'resourceName', ],
                'remark' => [ 'type' => 'string', 'locationName' => 'remark', ],
            ],
        ],
        'Charge' => [
            'type' => 'structure',
            'members' => [
                'chargeMode' => [ 'type' => 'string', 'locationName' => 'chargeMode', ],
                'chargeStatus' => [ 'type' => 'string', 'locationName' => 'chargeStatus', ],
                'chargeStartTime' => [ 'type' => 'string', 'locationName' => 'chargeStartTime', ],
                'chargeExpiredTime' => [ 'type' => 'string', 'locationName' => 'chargeExpiredTime', ],
                'chargeRetireTime' => [ 'type' => 'string', 'locationName' => 'chargeRetireTime', ],
            ],
        ],
        'ChargeDuration' => [
            'type' => 'structure',
            'members' => [
                'region' => [ 'type' => 'string', 'locationName' => 'region', ],
                'chargeDuration' => [ 'type' => 'string', 'locationName' => 'chargeDuration', ],
                'startTime' => [ 'type' => 'string', 'locationName' => 'startTime', ],
                'expireTime' => [ 'type' => 'string', 'locationName' => 'expireTime', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'updateTime' => [ 'type' => 'string', 'locationName' => 'updateTime', ],
            ],
        ],
        'ChargeSpec' => [
            'type' => 'structure',
            'members' => [
                'chargeMode' => [ 'type' => 'string', 'locationName' => 'chargeMode', ],
                'chargeStatus' => [ 'type' => 'string', 'locationName' => 'chargeStatus', ],
                'chargeStartTime' => [ 'type' => 'string', 'locationName' => 'chargeStartTime', ],
                'chargeExpiredTime' => [ 'type' => 'string', 'locationName' => 'chargeExpiredTime', ],
                'chargeRetireTime' => [ 'type' => 'string', 'locationName' => 'chargeRetireTime', ],
                'isCommitment' => [ 'type' => 'boolean', 'locationName' => 'isCommitment', ],
            ],
        ],
        'Cluster' => [
            'type' => 'structure',
            'members' => [
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'azType' => [ 'type' => 'string', 'locationName' => 'azType', ],
                'hpcClusterId' => [ 'type' => 'string', 'locationName' => 'hpcClusterId', ],
                'hpcClusterName' => [ 'type' => 'string', 'locationName' => 'hpcClusterName', ],
                'podIds' => [ 'type' => 'string', 'locationName' => 'podIds', ],
                'suIds' => [ 'type' => 'string', 'locationName' => 'suIds', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'updateTime' => [ 'type' => 'string', 'locationName' => 'updateTime', ],
            ],
        ],
        'CreateHpcNetDiagnoseSpec' => [
            'type' => 'structure',
            'members' => [
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'hpcClusterName' => [ 'type' => 'string', 'locationName' => 'hpcClusterName', ],
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
                'traffic' => [ 'type' => 'string', 'locationName' => 'traffic', ],
                'duration' => [ 'type' => 'integer', 'locationName' => 'duration', ],
                'qp' => [ 'type' => 'integer', 'locationName' => 'qp', ],
                'gdr' => [ 'type' => 'boolean', 'locationName' => 'gdr', ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
                'instances' => [ 'type' => 'list', 'member' => [ 'shape' => 'NetNodeSpec', ], ],
            ],
        ],
        'NetNodeSpec' => [
            'type' => 'structure',
            'members' => [
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
                'nic' => [ 'type' => 'string', 'locationName' => 'nic', ],
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
            ],
        ],
        'CreateWebTerminalSessionSpec' => [
            'type' => 'structure',
            'members' => [
                'resourceID' => [ 'type' => 'string', 'locationName' => 'resourceID', ],
            ],
        ],
        'HardwareStaticCheckSpec' => [
            'type' => 'structure',
            'members' => [
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'scopeType' => [ 'type' => 'string', 'locationName' => 'scopeType', ],
            ],
        ],
        'OneClickDiagnosisSpec' => [
            'type' => 'structure',
            'members' => [
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'scopeType' => [ 'type' => 'string', 'locationName' => 'scopeType', ],
            ],
        ],
        'NetworkNcclTestSpec' => [
            'type' => 'structure',
            'members' => [
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'communicationModel' => [ 'type' => 'string', 'locationName' => 'communicationModel', ],
                'gpuCount' => [ 'type' => 'integer', 'locationName' => 'gpuCount', ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
                'scopeType' => [ 'type' => 'string', 'locationName' => 'scopeType', ],
            ],
        ],
        'DiagnosticCompareDistributionItem' => [
            'type' => 'structure',
            'members' => [
                'checkValue' => [ 'type' => 'string', 'locationName' => 'checkValue', ],
                'count' => [ 'type' => 'integer', 'locationName' => 'count', ],
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'DiagnosticTaskSpec' => [
            'type' => 'structure',
            'members' => [
                'clusterName' => [ 'type' => 'string', 'locationName' => 'clusterName', ],
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'diagnosticType' => [ 'type' => 'string', 'locationName' => 'diagnosticType', ],
                'hardwareStaticCheckSpec' =>  [ 'shape' => 'HardwareStaticCheckSpec', ],
                'networkNcclTestSpec' =>  [ 'shape' => 'NetworkNcclTestSpec', ],
                'oneClickDiagnosisSpec' =>  [ 'shape' => 'OneClickDiagnosisSpec', ],
            ],
        ],
        'DiagnosticCompareItem' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'result' => [ 'type' => 'string', 'locationName' => 'result', ],
                'distribution' => [ 'type' => 'list', 'member' => [ 'shape' => 'DiagnosticCompareDistributionItem', ], ],
            ],
        ],
        'DiagnosticResultDetail' => [
            'type' => 'structure',
            'members' => [
                'diagnosticId' => [ 'type' => 'string', 'locationName' => 'diagnosticId', ],
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'clusterId' => [ 'type' => 'string', 'locationName' => 'clusterId', ],
                'clusterName' => [ 'type' => 'string', 'locationName' => 'clusterName', ],
                'region' => [ 'type' => 'string', 'locationName' => 'region', ],
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'scopeDisplay' => [ 'type' => 'string', 'locationName' => 'scopeDisplay', ],
                'diagnosticType' => [ 'type' => 'string', 'locationName' => 'diagnosticType', ],
                'diagnosticState' => [ 'type' => 'string', 'locationName' => 'diagnosticState', ],
                'diagnosticStateDisplay' => [ 'type' => 'string', 'locationName' => 'diagnosticStateDisplay', ],
                'hardwareStaticCheckSpec' =>  [ 'shape' => 'HardwareStaticCheckSpec', ],
                'hardwareStaticCheckResult' =>  [ 'shape' => 'HardwareStaticCheckResult', ],
                'networkNcclTestSpec' =>  [ 'shape' => 'NetworkNcclTestSpec', ],
                'networkNcclTestResult' =>  [ 'shape' => 'NetworkNcclTestResult', ],
                'oneClickDiagnosisSpec' =>  [ 'shape' => 'OneClickDiagnosisSpec', ],
                'oneClickDiagnosisResult' =>  [ 'shape' => 'OneClickDiagnosisResult', ],
                'createdTime' => [ 'type' => 'string', 'locationName' => 'createdTime', ],
                'endTime' => [ 'type' => 'string', 'locationName' => 'endTime', ],
            ],
        ],
        'HardwareStaticCheckNodeSummary' => [
            'type' => 'structure',
            'members' => [
                'nodeName' => [ 'type' => 'string', 'locationName' => 'nodeName', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
                'privateIpAddress' => [ 'type' => 'string', 'locationName' => 'privateIpAddress', ],
                'publicIpAddress' => [ 'type' => 'string', 'locationName' => 'publicIpAddress', ],
                'instanceType' => [ 'type' => 'string', 'locationName' => 'instanceType', ],
                'operatingSystem' => [ 'type' => 'string', 'locationName' => 'operatingSystem', ],
                'checkResult' => [ 'type' => 'string', 'locationName' => 'checkResult', ],
            ],
        ],
        'DiagnosticTaskSummary' => [
            'type' => 'structure',
            'members' => [
                'diagnosticId' => [ 'type' => 'string', 'locationName' => 'diagnosticId', ],
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'clusterId' => [ 'type' => 'string', 'locationName' => 'clusterId', ],
                'clusterName' => [ 'type' => 'string', 'locationName' => 'clusterName', ],
                'region' => [ 'type' => 'string', 'locationName' => 'region', ],
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'scopeDisplay' => [ 'type' => 'string', 'locationName' => 'scopeDisplay', ],
                'diagnosticType' => [ 'type' => 'string', 'locationName' => 'diagnosticType', ],
                'diagnosticState' => [ 'type' => 'string', 'locationName' => 'diagnosticState', ],
                'diagnosticStateDisplay' => [ 'type' => 'string', 'locationName' => 'diagnosticStateDisplay', ],
                'createdTime' => [ 'type' => 'string', 'locationName' => 'createdTime', ],
                'endTime' => [ 'type' => 'string', 'locationName' => 'endTime', ],
                'hardwareStaticCheckSpec' =>  [ 'shape' => 'HardwareStaticCheckSpec', ],
                'networkNcclTestSpec' =>  [ 'shape' => 'NetworkNcclTestSpec', ],
                'oneClickDiagnosisSpec' =>  [ 'shape' => 'OneClickDiagnosisSpec', ],
            ],
        ],
        'Gpu' => [
            'type' => 'structure',
            'members' => [
                'model' => [ 'type' => 'string', 'locationName' => 'model', ],
                'number' => [ 'type' => 'integer', 'locationName' => 'number', ],
                'vram' => [ 'type' => 'integer', 'locationName' => 'vram', ],
            ],
        ],
        'HPCAssistantAgent' => [
            'type' => 'structure',
            'members' => [
                'resourceId' => [ 'type' => 'string', 'locationName' => 'resourceId', ],
                'status' => [ 'type' => 'string', 'locationName' => 'status', ],
            ],
        ],
        'HpcNetDiagnoses' => [
            'type' => 'structure',
            'members' => [
                'id' => [ 'type' => 'string', 'locationName' => 'id', ],
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
                'clientNum' => [ 'type' => 'integer', 'locationName' => 'clientNum', ],
                'serverNum' => [ 'type' => 'integer', 'locationName' => 'serverNum', ],
                'nodeNum' => [ 'type' => 'integer', 'locationName' => 'nodeNum', ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'status' => [ 'type' => 'string', 'locationName' => 'status', ],
            ],
        ],
        'Result' => [
            'type' => 'structure',
            'members' => [
                'srcId' => [ 'type' => 'string', 'locationName' => 'srcId', ],
                'dstId' => [ 'type' => 'string', 'locationName' => 'dstId', ],
                'value' => [ 'type' => 'float', 'locationName' => 'value', ],
                'state' => [ 'type' => 'string', 'locationName' => 'state', ],
                'reason' => [ 'type' => 'string', 'locationName' => 'reason', ],
            ],
        ],
        'HpcNetDiagnose' => [
            'type' => 'structure',
            'members' => [
                'id' => [ 'type' => 'string', 'locationName' => 'id', ],
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'region' => [ 'type' => 'string', 'locationName' => 'region', ],
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'hpcClusterName' => [ 'type' => 'string', 'locationName' => 'hpcClusterName', ],
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
                'traffic' => [ 'type' => 'string', 'locationName' => 'traffic', ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'endTime' => [ 'type' => 'string', 'locationName' => 'endTime', ],
                'status' => [ 'type' => 'string', 'locationName' => 'status', ],
                'duration' => [ 'type' => 'integer', 'locationName' => 'duration', ],
                'qp' => [ 'type' => 'integer', 'locationName' => 'qp', ],
                'gdr' => [ 'type' => 'boolean', 'locationName' => 'gdr', ],
                'results' => [ 'type' => 'list', 'member' => [ 'shape' => 'Result', ], ],
            ],
        ],
        'RdmaNetworkInterface' => [
            'type' => 'structure',
            'members' => [
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'portId' => [ 'type' => 'string', 'locationName' => 'portId', ],
                'guid' => [ 'type' => 'string', 'locationName' => 'guid', ],
                'macAddress' => [ 'type' => 'string', 'locationName' => 'macAddress', ],
                'logicMacAddress' => [ 'type' => 'string', 'locationName' => 'logicMacAddress', ],
                'ipAddress' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'scene' => [ 'type' => 'string', 'locationName' => 'scene', ],
            ],
        ],
        'InstanceNetworkInterfaceAttachment' => [
            'type' => 'structure',
            'members' => [
                'deviceIndex' => [ 'type' => 'integer', 'locationName' => 'deviceIndex', ],
                'autoDelete' => [ 'type' => 'boolean', 'locationName' => 'autoDelete', ],
                'networkInterface' =>  [ 'shape' => 'InstanceNetworkInterface', ],
            ],
        ],
        'NetworkInterfacePrivateIp' => [
            'type' => 'structure',
            'members' => [
                'privateIpAddress' => [ 'type' => 'string', 'locationName' => 'privateIpAddress', ],
                'elasticIpId' => [ 'type' => 'string', 'locationName' => 'elasticIpId', ],
                'elasticIpAddress' => [ 'type' => 'string', 'locationName' => 'elasticIpAddress', ],
            ],
        ],
        'InstanceDiskAttachment' => [
            'type' => 'structure',
            'members' => [
                'diskCategory' => [ 'type' => 'string', 'locationName' => 'diskCategory', ],
                'autoDelete' => [ 'type' => 'boolean', 'locationName' => 'autoDelete', ],
                'localDisk' =>  [ 'shape' => 'LocalDisk', ],
                'status' => [ 'type' => 'string', 'locationName' => 'status', ],
            ],
        ],
        'InstanceInfo' => [
            'type' => 'structure',
            'members' => [
                'resourceId' => [ 'type' => 'string', 'locationName' => 'resourceId', ],
                'resourceName' => [ 'type' => 'string', 'locationName' => 'resourceName', ],
                'remark' => [ 'type' => 'string', 'locationName' => 'remark', ],
                'bind' => [ 'type' => 'list', 'member' => [ 'shape' => 'BindInfo', ], ],
            ],
        ],
        'Tag' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'InstanceNetworkInterface' => [
            'type' => 'structure',
            'members' => [
                'networkInterfaceId' => [ 'type' => 'string', 'locationName' => 'networkInterfaceId', ],
                'macAddress' => [ 'type' => 'string', 'locationName' => 'macAddress', ],
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'subnetId' => [ 'type' => 'string', 'locationName' => 'subnetId', ],
                'secondaryCidrs' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'secondaryIpMaskLen' => [ 'type' => 'integer', 'locationName' => 'secondaryIpMaskLen', ],
                'gateway' => [ 'type' => 'string', 'locationName' => 'gateway', ],
                'primaryIp' =>  [ 'shape' => 'NetworkInterfacePrivateIp', ],
            ],
        ],
        'Instance' => [
            'type' => 'structure',
            'members' => [
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
                'instanceName' => [ 'type' => 'string', 'locationName' => 'instanceName', ],
                'hostName' => [ 'type' => 'string', 'locationName' => 'hostName', ],
                'status' => [ 'type' => 'string', 'locationName' => 'status', ],
                'region' => [ 'type' => 'string', 'locationName' => 'region', ],
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'hpcClusterId' => [ 'type' => 'string', 'locationName' => 'hpcClusterId', ],
                'hpcClusterName' => [ 'type' => 'string', 'locationName' => 'hpcClusterName', ],
                'packageId' => [ 'type' => 'string', 'locationName' => 'packageId', ],
                'osType' => [ 'type' => 'string', 'locationName' => 'osType', ],
                'osVersion' => [ 'type' => 'string', 'locationName' => 'osVersion', ],
                'instanceType' => [ 'type' => 'string', 'locationName' => 'instanceType', ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'Tag', ], ],
                'resourceGroupId' => [ 'type' => 'string', 'locationName' => 'resourceGroupId', ],
                'systemDisk' =>  [ 'shape' => 'InstanceDiskAttachment', ],
                'dataDisks' => [ 'type' => 'list', 'member' => [ 'shape' => 'InstanceDiskAttachment', ], ],
                'rdmaNetworkInterfaces' => [ 'type' => 'list', 'member' => [ 'shape' => 'RdmaNetworkInterface', ], ],
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'subnetId' => [ 'type' => 'string', 'locationName' => 'subnetId', ],
                'privateIpAddress' => [ 'type' => 'string', 'locationName' => 'privateIpAddress', ],
                'elasticIpId' => [ 'type' => 'string', 'locationName' => 'elasticIpId', ],
                'elasticIpAddress' => [ 'type' => 'string', 'locationName' => 'elasticIpAddress', ],
                'primaryNetworkInterface' =>  [ 'shape' => 'InstanceNetworkInterfaceAttachment', ],
                'launchTime' => [ 'type' => 'string', 'locationName' => 'launchTime', ],
                'charge' =>  [ 'shape' => 'ChargeSpec', ],
                'bootMode' => [ 'type' => 'string', 'locationName' => 'bootMode', ],
                'architecture' => [ 'type' => 'string', 'locationName' => 'architecture', ],
                'progress' => [ 'type' => 'integer', 'locationName' => 'progress', ],
                'keyNames' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'LocalDisk' => [
            'type' => 'structure',
            'members' => [
                'diskType' => [ 'type' => 'string', 'locationName' => 'diskType', ],
                'diskSizeGB' => [ 'type' => 'integer', 'locationName' => 'diskSizeGB', ],
            ],
        ],
        'InstanceNetworkInterfaceAttachmentSpec' => [
            'type' => 'structure',
            'members' => [
                'deviceIndex' => [ 'type' => 'integer', 'locationName' => 'deviceIndex', ],
                'networkInterface' =>  [ 'shape' => 'NetworkInterfaceSpec', ],
            ],
        ],
        'NetworkInterfaceSpec' => [
            'type' => 'structure',
            'members' => [
                'subnetId' => [ 'type' => 'string', 'locationName' => 'subnetId', ],
                'primaryIpAddress' => [ 'type' => 'string', 'locationName' => 'primaryIpAddress', ],
                'secondaryIpMaskLen' => [ 'type' => 'integer', 'locationName' => 'secondaryIpMaskLen', ],
                'secondaryIpMaskCount' => [ 'type' => 'integer', 'locationName' => 'secondaryIpMaskCount', ],
            ],
        ],
        'InstanceChargeSpec' => [
            'type' => 'structure',
            'members' => [
                'chargeMode' => [ 'type' => 'string', 'locationName' => 'chargeMode', ],
                'chargeUnit' => [ 'type' => 'string', 'locationName' => 'chargeUnit', ],
                'chargeDuration' => [ 'type' => 'integer', 'locationName' => 'chargeDuration', ],
                'autoRenew' => [ 'type' => 'boolean', 'locationName' => 'autoRenew', ],
                'isCommitment' => [ 'type' => 'boolean', 'locationName' => 'isCommitment', ],
            ],
        ],
        'Userdata' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'InstanceSpec' => [
            'type' => 'structure',
            'members' => [
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'instanceType' => [ 'type' => 'string', 'locationName' => 'instanceType', ],
                'packageId' => [ 'type' => 'string', 'locationName' => 'packageId', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'hostName' => [ 'type' => 'string', 'locationName' => 'hostName', ],
                'password' => [ 'type' => 'string', 'locationName' => 'password', ],
                'passwordAuth' => [ 'type' => 'string', 'locationName' => 'passwordAuth', ],
                'keyNames' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'primaryNetworkInterface' =>  [ 'shape' => 'InstanceNetworkInterfaceAttachmentSpec', ],
                'charge' =>  [ 'shape' => 'InstanceChargeSpec', ],
                'userdata' => [ 'type' => 'list', 'member' => [ 'shape' => 'Userdata', ], ],
                'metadata' => [ 'type' => 'list', 'member' => [ 'shape' => 'Metadata', ], ],
                'su' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'hpcClusterId' => [ 'type' => 'string', 'locationName' => 'hpcClusterId', ],
                'hpcClusterName' => [ 'type' => 'string', 'locationName' => 'hpcClusterName', ],
                'resourceGroupId' => [ 'type' => 'string', 'locationName' => 'resourceGroupId', ],
                'userTags' => [ 'type' => 'list', 'member' => [ 'shape' => 'Tag', ], ],
            ],
        ],
        'Metadata' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'value' => [ 'type' => 'string', 'locationName' => 'value', ],
            ],
        ],
        'InstanceTaskProgress' => [
            'type' => 'structure',
            'members' => [
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
                'lookupStatus' => [ 'type' => 'string', 'locationName' => 'lookupStatus', ],
                'instanceStatus' => [ 'type' => 'string', 'locationName' => 'instanceStatus', ],
                'operationStatus' => [ 'type' => 'string', 'locationName' => 'operationStatus', ],
                'currentStage' =>  [ 'shape' => 'CurrentStage', ],
            ],
        ],
        'CurrentStage' => [
            'type' => 'structure',
            'members' => [
                'stage' => [ 'type' => 'string', 'locationName' => 'stage', ],
                'status' => [ 'type' => 'string', 'locationName' => 'status', ],
            ],
        ],
        'InstanceTypeState' => [
            'type' => 'structure',
            'members' => [
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'clusterId' => [ 'type' => 'string', 'locationName' => 'clusterId', ],
                'inStock' => [ 'type' => 'boolean', 'locationName' => 'inStock', ],
                'availableCount' => [ 'type' => 'integer', 'locationName' => 'availableCount', ],
            ],
        ],
        'Rdma' => [
            'type' => 'structure',
            'members' => [
                'count' => [ 'type' => 'integer', 'locationName' => 'count', ],
                'bandwidthGbps' => [ 'type' => 'integer', 'locationName' => 'bandwidthGbps', ],
            ],
        ],
        'InstanceType' => [
            'type' => 'structure',
            'members' => [
                'family' => [ 'type' => 'string', 'locationName' => 'family', ],
                'instanceType' => [ 'type' => 'string', 'locationName' => 'instanceType', ],
                'cpu' => [ 'type' => 'integer', 'locationName' => 'cpu', ],
                'architecture' => [ 'type' => 'string', 'locationName' => 'architecture', ],
                'memoryMB' => [ 'type' => 'integer', 'locationName' => 'memoryMB', ],
                'nicLimit' => [ 'type' => 'integer', 'locationName' => 'nicLimit', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'forbiddenElasticIp' => [ 'type' => 'boolean', 'locationName' => 'forbiddenElasticIp', ],
                'state' => [ 'type' => 'list', 'member' => [ 'shape' => 'InstanceTypeState', ], ],
                'rdma' =>  [ 'shape' => 'Rdma', ],
                'rdmaInfos' => [ 'type' => 'list', 'member' => [ 'shape' => 'RdmaInfo', ], ],
                'generation' => [ 'type' => 'integer', 'locationName' => 'generation', ],
                'localDisks' => [ 'type' => 'list', 'member' => [ 'shape' => 'LocalDisk', ], ],
            ],
        ],
        'RdmaInfo' => [
            'type' => 'structure',
            'members' => [
                'scene' => [ 'type' => 'string', 'locationName' => 'scene', ],
                'encapType' => [ 'type' => 'string', 'locationName' => 'encapType', ],
                'count' => [ 'type' => 'integer', 'locationName' => 'count', ],
                'isBond' => [ 'type' => 'integer', 'locationName' => 'isBond', ],
                'bandwidthGbps' => [ 'type' => 'integer', 'locationName' => 'bandwidthGbps', ],
            ],
        ],
        'Keypair' => [
            'type' => 'structure',
            'members' => [
                'keyName' => [ 'type' => 'string', 'locationName' => 'keyName', ],
                'keyFingerprint' => [ 'type' => 'string', 'locationName' => 'keyFingerprint', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'NetworkTopology' => [
            'type' => 'structure',
            'members' => [
                'clusterLayers' => [ 'type' => 'list', 'member' => [ 'shape' => 'ClusterLayer', ], ],
            ],
        ],
        'InstanceLayer' => [
            'type' => 'structure',
            'members' => [
                'layerType' => [ 'type' => 'string', 'locationName' => 'layerType', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
                'instanceName' => [ 'type' => 'string', 'locationName' => 'instanceName', ],
                'hostName' => [ 'type' => 'string', 'locationName' => 'hostName', ],
                'privateIpAddress' => [ 'type' => 'string', 'locationName' => 'privateIpAddress', ],
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'instanceType' => [ 'type' => 'string', 'locationName' => 'instanceType', ],
                'cidrMask' => [ 'type' => 'integer', 'locationName' => 'cidrMask', ],
            ],
        ],
        'ClusterLayer' => [
            'type' => 'structure',
            'members' => [
                'layerType' => [ 'type' => 'string', 'locationName' => 'layerType', ],
                'id' => [ 'type' => 'string', 'locationName' => 'id', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'podLayers' => [ 'type' => 'list', 'member' => [ 'shape' => 'PodLayer', ], ],
            ],
        ],
        'PodLayer' => [
            'type' => 'structure',
            'members' => [
                'layerType' => [ 'type' => 'string', 'locationName' => 'layerType', ],
                'id' => [ 'type' => 'string', 'locationName' => 'id', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'suLayers' => [ 'type' => 'list', 'member' => [ 'shape' => 'SuLayer', ], ],
            ],
        ],
        'SuLayer' => [
            'type' => 'structure',
            'members' => [
                'layerType' => [ 'type' => 'string', 'locationName' => 'layerType', ],
                'id' => [ 'type' => 'string', 'locationName' => 'id', ],
                'name' => [ 'type' => 'string', 'locationName' => 'name', ],
                'instanceLayers' => [ 'type' => 'list', 'member' => [ 'shape' => 'InstanceLayer', ], ],
            ],
        ],
        'PackageInfo' => [
            'type' => 'structure',
            'members' => [
                'packageId' => [ 'type' => 'string', 'locationName' => 'packageId', ],
                'packageName' => [ 'type' => 'string', 'locationName' => 'packageName', ],
                'osType' => [ 'type' => 'string', 'locationName' => 'osType', ],
                'osVersion' => [ 'type' => 'string', 'locationName' => 'osVersion', ],
                'architecture' => [ 'type' => 'string', 'locationName' => 'architecture', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'createTime' => [ 'type' => 'string', 'locationName' => 'createTime', ],
            ],
        ],
        'Quota' => [
            'type' => 'structure',
            'members' => [
                'region' => [ 'type' => 'string', 'locationName' => 'region', ],
                'resourceType' => [ 'type' => 'string', 'locationName' => 'resourceType', ],
                'used' => [ 'type' => 'integer', 'locationName' => 'used', ],
                'limited' => [ 'type' => 'integer', 'locationName' => 'limited', ],
            ],
        ],
        'TagFilter' => [
            'type' => 'structure',
            'members' => [
                'key' => [ 'type' => 'string', 'locationName' => 'key', ],
                'values' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'TaskFinishedSpec' => [
            'type' => 'structure',
            'members' => [
                'errorMsg' => [ 'type' => 'string', 'locationName' => 'errorMsg', ],
                'eventType' => [ 'type' => 'string', 'locationName' => 'eventType', ],
                'instanceID' => [ 'type' => 'string', 'locationName' => 'instanceID', ],
                'stdout' => [ 'type' => 'string', 'locationName' => 'stdout', ],
                'taskID' => [ 'type' => 'string', 'locationName' => 'taskID', ],
                'taskStatus' => [ 'type' => 'string', 'locationName' => 'taskStatus', ],
                'userVars' => [ 'type' => 'object', 'locationName' => 'userVars', ],
            ],
        ],
        'WebTerminalSessionInfo' => [
            'type' => 'structure',
            'members' => [
                'agentSessionURL' => [ 'type' => 'string', 'locationName' => 'agentSessionURL', ],
                'expireAt' => [ 'type' => 'long', 'locationName' => 'expireAt', ],
                'sessionID' => [ 'type' => 'string', 'locationName' => 'sessionID', ],
                'token' => [ 'type' => 'string', 'locationName' => 'token', ],
                'userWSURL' => [ 'type' => 'string', 'locationName' => 'userWSURL', ],
            ],
        ],
        'OneClickDiagnosisResult' => [
            'type' => 'structure',
            'members' => [
                'compareItems' => [ 'type' => 'list', 'member' => [ 'shape' => 'DiagnosticCompareItem', ], ],
                'instanceResults' => [ 'type' => 'list', 'member' => [ 'shape' => 'OneClickDiagnosisInstanceResult', ], ],
                'failureReason' => [ 'type' => 'string', 'locationName' => 'failureReason', ],
                'summary' => [ 'type' => 'map', 'key' => [ 'type' => 'string', ], 'value' => [ 'type' => 'string', ], ],
            ],
        ],
        'DescribeDiagnosticResultsResultShape' => [
            'type' => 'structure',
            'members' => [
                'diagnosticResults' => [ 'type' => 'list', 'member' => [ 'shape' => 'DiagnosticTaskSummary', ], ],
                'totalCount' => [ 'type' => 'integer', 'locationName' => 'totalCount', ],
            ],
        ],
        'OneClickDiagnosisInstanceResult' => [
            'type' => 'structure',
            'members' => [
                'nodeName' => [ 'type' => 'string', 'locationName' => 'nodeName', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
                'privateIpAddress' => [ 'type' => 'string', 'locationName' => 'privateIpAddress', ],
                'publicIpAddress' => [ 'type' => 'string', 'locationName' => 'publicIpAddress', ],
                'instanceType' => [ 'type' => 'string', 'locationName' => 'instanceType', ],
                'operatingSystem' => [ 'type' => 'string', 'locationName' => 'operatingSystem', ],
                'checkResult' => [ 'type' => 'string', 'locationName' => 'checkResult', ],
                'result' => [ 'type' => 'string', 'locationName' => 'result', ],
                'failureReason' => [ 'type' => 'string', 'locationName' => 'failureReason', ],
            ],
        ],
        'DescribeDiagnosticResultsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeDiagnosticResultsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeDiagnosticResultsResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeDiagnosticResultResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeDiagnosticResultResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteDiagnosticTaskResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'NetworkNcclTestResult' => [
            'type' => 'structure',
            'members' => [
                'ncclTestCheckResult' => [ 'type' => 'string', 'locationName' => 'ncclTestCheckResult', ],
            ],
        ],
        'CreateDiagnosticTaskResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateDiagnosticTaskResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeDiagnosticResultResultShape' => [
            'type' => 'structure',
            'members' => [
                'diagnosticResultDetail' =>  [ 'shape' => 'DiagnosticResultDetail', ],
            ],
        ],
        'CreateDiagnosticTaskResultShape' => [
            'type' => 'structure',
            'members' => [
                'diagnosticId' => [ 'type' => 'string', 'locationName' => 'diagnosticId', ],
            ],
        ],
        'DiagnosticCheckResult' => [
            'type' => 'structure',
            'members' => [
                'serialNumber' => [ 'type' => 'integer', 'locationName' => 'serialNumber', ],
                'diagnosticItem' => [ 'type' => 'string', 'locationName' => 'diagnosticItem', ],
                'diagnosticResult' => [ 'type' => 'string', 'locationName' => 'diagnosticResult', ],
                'description' => [ 'type' => 'string', 'locationName' => 'description', ],
                'passCondition' => [ 'type' => 'string', 'locationName' => 'passCondition', ],
                'priority' => [ 'type' => 'string', 'locationName' => 'priority', ],
                'node' => [ 'type' => 'string', 'locationName' => 'node', ],
                'checkValue' => [ 'type' => 'object', 'locationName' => 'checkValue', ],
                'diagnosticStatus' => [ 'type' => 'string', 'locationName' => 'diagnosticStatus', ],
                'failureReason' => [ 'type' => 'string', 'locationName' => 'failureReason', ],
            ],
        ],
        'DescribeDiagnosticResultRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'diagnosticId' => [ 'type' => 'string', 'locationName' => 'diagnosticId', ],
            ],
        ],
        'DeleteDiagnosticTaskResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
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
        'DeleteDiagnosticTaskRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'diagnosticId' => [ 'type' => 'string', 'locationName' => 'diagnosticId', ],
            ],
        ],
        'CreateDiagnosticTaskRequestShape' => [
            'type' => 'structure',
            'members' => [
                'clusterName' => [ 'type' => 'string', 'locationName' => 'clusterName', ],
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'diagnosticType' => [ 'type' => 'string', 'locationName' => 'diagnosticType', ],
                'hardwareStaticCheckSpec' =>  [ 'shape' => 'HardwareStaticCheckSpec', ],
                'networkNcclTestSpec' =>  [ 'shape' => 'NetworkNcclTestSpec', ],
                'oneClickDiagnosisSpec' =>  [ 'shape' => 'OneClickDiagnosisSpec', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'HardwareStaticCheckResult' => [
            'type' => 'structure',
            'members' => [
                'compareItems' => [ 'type' => 'list', 'member' => [ 'shape' => 'DiagnosticCompareItem', ], ],
                'nodeResults' => [ 'type' => 'map', 'key' => [ 'type' => 'string', ], 'value' => [ 'type' => 'string', ], ],
                'nodeSummary' => [ 'type' => 'map', 'key' => [ 'type' => 'string', ], 'value' => [ 'type' => 'string', ], ],
            ],
        ],
        'DescribeHPCAssistantAgentsResultShape' => [
            'type' => 'structure',
            'members' => [
                'hpcAssistantAgents' => [ 'type' => 'list', 'member' => [ 'shape' => 'HPCAssistantAgent', ], ],
            ],
        ],
        'DescribeHPCAssistantAgentsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeHPCAssistantAgentsResultShape', ],
            ],
        ],
        'DescribeHPCAssistantAgentsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
            ],
        ],
        'DescribeHpcNetDiagnosesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteHpcNetDiagnoseResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'CreateHpcNetDiagnoseResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateHpcNetDiagnoseResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateHpcNetDiagnoseRequestShape' => [
            'type' => 'structure',
            'members' => [
                'az' => [ 'type' => 'string', 'locationName' => 'az', ],
                'vpcId' => [ 'type' => 'string', 'locationName' => 'vpcId', ],
                'hpcClusterName' => [ 'type' => 'string', 'locationName' => 'hpcClusterName', ],
                'type' => [ 'type' => 'string', 'locationName' => 'type', ],
                'traffic' => [ 'type' => 'string', 'locationName' => 'traffic', ],
                'duration' => [ 'type' => 'integer', 'locationName' => 'duration', ],
                'qp' => [ 'type' => 'integer', 'locationName' => 'qp', ],
                'gdr' => [ 'type' => 'boolean', 'locationName' => 'gdr', ],
                'port' => [ 'type' => 'integer', 'locationName' => 'port', ],
                'instances' => [ 'type' => 'list', 'member' => [ 'shape' => 'NetNodeSpec', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteHpcNetDiagnoseResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteHpcNetDiagnoseRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'hpcNetworkDiagnoseId' => [ 'type' => 'string', 'locationName' => 'hpcNetworkDiagnoseId', ],
            ],
        ],
        'DescribeHpcNetDiagnosesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeHpcNetDiagnosesResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeHpcNetDiagnosesResultShape' => [
            'type' => 'structure',
            'members' => [
                'hpcNetworkDiagnoseViews' => [ 'type' => 'list', 'member' => [ 'shape' => 'HpcNetDiagnoses', ], ],
                'totalCount' => [ 'type' => 'integer', 'locationName' => 'totalCount', ],
            ],
        ],
        'CreateHpcNetDiagnoseResultShape' => [
            'type' => 'structure',
            'members' => [
                'hpcNetworkDiagnoseId' => [ 'type' => 'string', 'locationName' => 'hpcNetworkDiagnoseId', ],
            ],
        ],
        'DescribeInstanceTypesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeInstanceTypesResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeInstanceTypesResultShape' => [
            'type' => 'structure',
            'members' => [
                'instanceTypes' => [ 'type' => 'list', 'member' => [ 'shape' => 'InstanceType', ], ],
                'totalCount' => [ 'type' => 'integer', 'locationName' => 'totalCount', ],
            ],
        ],
        'DescribeInstanceTypesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'ModifyInstanceAttributeRequestShape' => [
            'type' => 'structure',
            'members' => [
                'instanceName' => [ 'type' => 'string', 'locationName' => 'instanceName', ],
                'userdata' => [ 'type' => 'list', 'member' => [ 'shape' => 'Userdata', ], ],
                'metadata' => [ 'type' => 'list', 'member' => [ 'shape' => 'Metadata', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'DescribeInstanceResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeInstanceResultShape', ],
            ],
        ],
        'StopInstanceRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'CreateInstancesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateInstancesResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeBillingInstancesResultShape' => [
            'type' => 'structure',
            'members' => [
                'instances' => [ 'type' => 'list', 'member' => [ 'shape' => 'BillingInstance', ], ],
                'total' => [ 'type' => 'integer', 'locationName' => 'total', ],
            ],
        ],
        'RecoverInstanceResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'ModifyInstancePasswordResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'AssociateElasticIpResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'ModifyInstancePasswordResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'ExportInstancesDataResultShape' => [
            'type' => 'structure',
            'members' => [
                'taskId' => [ 'type' => 'integer', 'locationName' => 'taskId', ],
            ],
        ],
        'AssociateElasticIpResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DisassociateElasticIpResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'StartInstanceResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'ModifyInstanceAttributeResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeChargeDurationResultShape' => [
            'type' => 'structure',
            'members' => [
                'chargeDuration' =>  [ 'shape' => 'ChargeDuration', ],
            ],
        ],
        'DescribeBillingInstancesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'CreateInstancesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'instanceSpec' =>  [ 'shape' => 'InstanceSpec', ],
                'maxCount' => [ 'type' => 'integer', 'locationName' => 'maxCount', ],
                'dryRun' => [ 'type' => 'boolean', 'locationName' => 'dryRun', ],
                'clientToken' => [ 'type' => 'string', 'locationName' => 'clientToken', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DisassociateElasticIpRequestShape' => [
            'type' => 'structure',
            'members' => [
                'elasticIpId' => [ 'type' => 'string', 'locationName' => 'elasticIpId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'AssociateElasticIpRequestShape' => [
            'type' => 'structure',
            'members' => [
                'elasticIpId' => [ 'type' => 'string', 'locationName' => 'elasticIpId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'ExportInstancesDataRequestShape' => [
            'type' => 'structure',
            'members' => [
                'startPage' => [ 'type' => 'integer', 'locationName' => 'startPage', ],
                'endPage' => [ 'type' => 'integer', 'locationName' => 'endPage', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'TagFilter', ], ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'columns' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'networkTopologyOrder' => [ 'type' => 'boolean', 'locationName' => 'networkTopologyOrder', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeBillingInstancesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeBillingInstancesResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'StopInstanceResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeInstancesResultShape' => [
            'type' => 'structure',
            'members' => [
                'instances' => [ 'type' => 'list', 'member' => [ 'shape' => 'Instance', ], ],
                'totalCount' => [ 'type' => 'integer', 'locationName' => 'totalCount', ],
            ],
        ],
        'DisassociateElasticIpResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeInstanceTaskProgressesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeInstanceTaskProgressesResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'StartInstanceRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'DescribeInstancesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'tags' => [ 'type' => 'list', 'member' => [ 'shape' => 'TagFilter', ], ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'RebuildInstanceResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'RebootInstanceResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'RebootInstanceResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'RecoverInstanceRequestShape' => [
            'type' => 'structure',
            'members' => [
                'password' => [ 'type' => 'string', 'locationName' => 'password', ],
                'passwordAuth' => [ 'type' => 'string', 'locationName' => 'passwordAuth', ],
                'keyNames' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'DescribeChargeDurationResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeChargeDurationResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeChargeDurationRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'RebootInstanceRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'StopInstanceResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'StartInstanceResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeInstanceTaskProgressesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeInstanceResultShape' => [
            'type' => 'structure',
            'members' => [
                'instance' =>  [ 'shape' => 'Instance', ],
            ],
        ],
        'DescribeInstancesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeInstancesResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'RebuildInstanceRequestShape' => [
            'type' => 'structure',
            'members' => [
                'password' => [ 'type' => 'string', 'locationName' => 'password', ],
                'passwordAuth' => [ 'type' => 'string', 'locationName' => 'passwordAuth', ],
                'keyNames' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'packageId' => [ 'type' => 'string', 'locationName' => 'packageId', ],
                'hostName' => [ 'type' => 'string', 'locationName' => 'hostName', ],
                'metadata' => [ 'type' => 'list', 'member' => [ 'shape' => 'Metadata', ], ],
                'userdata' => [ 'type' => 'list', 'member' => [ 'shape' => 'Userdata', ], ],
                'clearDataDisks' => [ 'type' => 'boolean', 'locationName' => 'clearDataDisks', ],
                'secondaryIpMaskLen' => [ 'type' => 'integer', 'locationName' => 'secondaryIpMaskLen', ],
                'secondaryIpMaskCount' => [ 'type' => 'integer', 'locationName' => 'secondaryIpMaskCount', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'DescribeInstanceRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'ModifyInstancePasswordRequestShape' => [
            'type' => 'structure',
            'members' => [
                'password' => [ 'type' => 'string', 'locationName' => 'password', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'RebuildInstanceResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'ExportInstancesDataResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'ExportInstancesDataResultShape', ],
            ],
        ],
        'ModifyInstanceAttributeResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'RecoverInstanceResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateInstancesResultShape' => [
            'type' => 'structure',
            'members' => [
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'DescribeInstanceTaskProgressesResultShape' => [
            'type' => 'structure',
            'members' => [
                'taskProgresses' => [ 'type' => 'list', 'member' => [ 'shape' => 'InstanceTaskProgress', ], ],
            ],
        ],
        'ImportKeypairResultShape' => [
            'type' => 'structure',
            'members' => [
                'keyName' => [ 'type' => 'string', 'locationName' => 'keyName', ],
                'keyFingerprint' => [ 'type' => 'string', 'locationName' => 'keyFingerprint', ],
            ],
        ],
        'DetachKeypairResultShape' => [
            'type' => 'structure',
            'members' => [
                'successInstanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'failInstanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'DetachKeypairRequestShape' => [
            'type' => 'structure',
            'members' => [
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'keyName' => [ 'type' => 'string', 'locationName' => 'keyName', ],
            ],
        ],
        'DescribeKeypairsResultShape' => [
            'type' => 'structure',
            'members' => [
                'keypairs' => [ 'type' => 'list', 'member' => [ 'shape' => 'Keypair', ], ],
                'totalCount' => [ 'type' => 'integer', 'locationName' => 'totalCount', ],
            ],
        ],
        'DescribeKeypairsRequestShape' => [
            'type' => 'structure',
            'members' => [
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'CreateKeypairResultShape' => [
            'type' => 'structure',
            'members' => [
                'keyName' => [ 'type' => 'string', 'locationName' => 'keyName', ],
                'privateKey' => [ 'type' => 'string', 'locationName' => 'privateKey', ],
                'keyFingerprint' => [ 'type' => 'string', 'locationName' => 'keyFingerprint', ],
            ],
        ],
        'DeleteKeypairResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeKeypairsResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeKeypairsResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateKeypairResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'CreateKeypairResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'ImportKeypairResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'ImportKeypairResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'ImportKeypairRequestShape' => [
            'type' => 'structure',
            'members' => [
                'keyName' => [ 'type' => 'string', 'locationName' => 'keyName', ],
                'publicKey' => [ 'type' => 'string', 'locationName' => 'publicKey', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DeleteKeypairResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'AttachKeypairResultShape' => [
            'type' => 'structure',
            'members' => [
                'successInstanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'failInstanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
            ],
        ],
        'DetachKeypairResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DetachKeypairResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'AttachKeypairResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'AttachKeypairResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DeleteKeypairRequestShape' => [
            'type' => 'structure',
            'members' => [
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'keyName' => [ 'type' => 'string', 'locationName' => 'keyName', ],
            ],
        ],
        'CreateKeypairRequestShape' => [
            'type' => 'structure',
            'members' => [
                'keyName' => [ 'type' => 'string', 'locationName' => 'keyName', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'AttachKeypairRequestShape' => [
            'type' => 'structure',
            'members' => [
                'instanceIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'keyName' => [ 'type' => 'string', 'locationName' => 'keyName', ],
            ],
        ],
        'DescribeNetworkTopologyResultShape' => [
            'type' => 'structure',
            'members' => [
                'networkTopology' =>  [ 'shape' => 'NetworkTopology', ],
            ],
        ],
        'DescribeNetworkRelationshipResultShape' => [
            'type' => 'structure',
            'members' => [
                'relationship' => [ 'type' => 'string', 'locationName' => 'relationship', ],
            ],
        ],
        'CreateSecondaryCidrRequestShape' => [
            'type' => 'structure',
            'members' => [
                'networkInterfaceId' => [ 'type' => 'string', 'locationName' => 'networkInterfaceId', ],
                'secondaryIpMaskCount' => [ 'type' => 'integer', 'locationName' => 'secondaryIpMaskCount', ],
                'secondaryIpMaskLen' => [ 'type' => 'integer', 'locationName' => 'secondaryIpMaskLen', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
            ],
        ],
        'DescribeNetworkTopologyRequestShape' => [
            'type' => 'structure',
            'members' => [
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeNetworkRelationshipRequestShape' => [
            'type' => 'structure',
            'members' => [
                'instanceId1' => [ 'type' => 'string', 'locationName' => 'instanceId1', ],
                'instanceId2' => [ 'type' => 'string', 'locationName' => 'instanceId2', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeCommunicationRangeRequestShape' => [
            'type' => 'structure',
            'members' => [
                'instanceId' => [ 'type' => 'string', 'locationName' => 'instanceId', ],
                'communicationRange' => [ 'type' => 'string', 'locationName' => 'communicationRange', ],
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeCommunicationRangeResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeCommunicationRangeResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateSecondaryCidrResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeNetworkRelationshipResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeNetworkRelationshipResultShape', ],
            ],
        ],
        'DescribeNetworkTopologyResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeNetworkTopologyResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateSecondaryCidrResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeCommunicationRangeResultShape' => [
            'type' => 'structure',
            'members' => [
                'instances' => [ 'type' => 'list', 'member' => [ 'shape' => 'Instance', ], ],
                'totalCount' => [ 'type' => 'integer', 'locationName' => 'totalCount', ],
            ],
        ],
        'DescribePackageResultShape' => [
            'type' => 'structure',
            'members' => [
                'packageInfo' =>  [ 'shape' => 'PackageInfo', ],
            ],
        ],
        'DescribePackagesResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribePackagesResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribePackagesResultShape' => [
            'type' => 'structure',
            'members' => [
                'packageList' => [ 'type' => 'list', 'member' => [ 'shape' => 'PackageInfo', ], ],
                'totalCount' => [ 'type' => 'integer', 'locationName' => 'totalCount', ],
            ],
        ],
        'DescribePackagesRequestShape' => [
            'type' => 'structure',
            'members' => [
                'packageName' => [ 'type' => 'string', 'locationName' => 'packageName', ],
                'packageIds' => [ 'type' => 'list', 'member' => [ 'type' => 'string', ], ],
                'osType' => [ 'type' => 'string', 'locationName' => 'osType', ],
                'architecture' => [ 'type' => 'string', 'locationName' => 'architecture', ],
                'pageNumber' => [ 'type' => 'integer', 'locationName' => 'pageNumber', ],
                'pageSize' => [ 'type' => 'integer', 'locationName' => 'pageSize', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribePackageResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribePackageResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribePackageRequestShape' => [
            'type' => 'structure',
            'members' => [
                'packageId' => [ 'type' => 'string', 'locationName' => 'packageId', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'TaskFinishedRequestShape' => [
            'type' => 'structure',
            'members' => [
                'body' =>  [ 'shape' => 'TaskFinishedSpec', ],
                'taskID' => [ 'type' => 'string', 'locationName' => 'taskID', ],
            ],
        ],
        'TaskHeartbeatResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'TaskHeartbeatResultShape', ],
            ],
        ],
        'TaskFinishedResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeTasksResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'DescribeTasksResultShape', ],
            ],
        ],
        'TaskHeartbeatResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'DescribeTasksRequestShape' => [
            'type' => 'structure',
            'members' => [
                'resourceID' => [ 'type' => 'string', 'locationName' => 'resourceID', ],
            ],
        ],
        'DescribeTasksResultShape' => [
            'type' => 'structure',
            'members' => [
                'tasks' => [ 'type' => 'list', 'member' => [ 'type' => 'object', ], ],
                'totalCount' => [ 'type' => 'long', 'locationName' => 'totalCount', ],
            ],
        ],
        'TaskHeartbeatRequestShape' => [
            'type' => 'structure',
            'members' => [
                'taskID' => [ 'type' => 'string', 'locationName' => 'taskID', ],
            ],
        ],
        'TaskFinishedResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'TaskFinishedResultShape', ],
            ],
        ],
        'DescribeQuotaRequestShape' => [
            'type' => 'structure',
            'members' => [
                'resourceType' => [ 'type' => 'string', 'locationName' => 'resourceType', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeQuotaResultShape' => [
            'type' => 'structure',
            'members' => [
                'quota' =>  [ 'shape' => 'Quota', ],
            ],
        ],
        'DescribeQuotaResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeQuotaResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'CreateWebTerminalSessionResultShape' => [
            'type' => 'structure',
            'members' => [
                'expireAt' => [ 'type' => 'long', 'locationName' => 'expireAt', ],
                'sessionID' => [ 'type' => 'string', 'locationName' => 'sessionID', ],
                'userWSURL' => [ 'type' => 'string', 'locationName' => 'userWSURL', ],
            ],
        ],
        'CreateWebTerminalSessionResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'CreateWebTerminalSessionResultShape', ],
            ],
        ],
        'CreateWebTerminalSessionRequestShape' => [
            'type' => 'structure',
            'members' => [
                'resourceID' => [ 'type' => 'string', 'locationName' => 'resourceID', ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'DescribeAvailableClustersResponseShape' => [
            'type' => 'structure',
            'members' => [
                'result' =>  [ 'shape' => 'DescribeAvailableClustersResultShape', ],
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
            ],
        ],
        'DescribeAvailableClustersResultShape' => [
            'type' => 'structure',
            'members' => [
                'clusters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Cluster', ], ],
            ],
        ],
        'DescribeAvailableClustersRequestShape' => [
            'type' => 'structure',
            'members' => [
                'filters' => [ 'type' => 'list', 'member' => [ 'shape' => 'Filter', ], ],
                'regionId' => [ 'type' => 'string', 'locationName' => 'regionId', ],
            ],
        ],
        'EventRemoteWriteResponseShape' => [
            'type' => 'structure',
            'members' => [
                'requestId' => [ 'type' => 'string', 'locationName' => 'requestId', ],
                'result' =>  [ 'shape' => 'EventRemoteWriteResultShape', ],
            ],
        ],
        'EventRemoteWriteResultShape' => [
            'type' => 'structure',
            'members' => [
            ],
        ],
        'EventRemoteWriteRequestShape' => [
            'type' => 'structure',
            'members' => [
                'route' => [ 'type' => 'string', 'locationName' => 'route', ],
                'body' => [ 'type' => '', 'locationName' => 'body', ],
            ],
        ],
    ],
];
