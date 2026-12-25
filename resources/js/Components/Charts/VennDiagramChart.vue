<script setup>
import { ref, computed, onMounted, watch, nextTick } from 'vue';

const props = defineProps({
    chartData: Object,
    title: String,
    height: { type: [String, Number], default: 350 },
    colors: { type: Array, default: () => ['#ef874b', '#50829b', '#748d63'] }
});

const canvasRef = ref(null);



const vennData = computed(() => props.chartData?.vennData || { sets: [], overlaps: [] });


const calculateExclusiveValues = () => {
    const sets = vennData.value.sets || [];
    const overlaps = vennData.value.overlaps || [];
    
    if (sets.length === 0) return { exclusives: [], pairwiseExclusives: [], centerValue: 0 };
    
    
    const getOverlapSize = (setNames) => {
        const overlap = overlaps.find(o => {
            if (o.sets.length !== setNames.length) return false;
            return setNames.every(name => o.sets.includes(name));
        });
        return overlap?.size || 0;
    };
    
    if (sets.length === 2) {
        const abOverlap = getOverlapSize([sets[0].name, sets[1].name]);
        
        
        const exclusiveA = sets[0].size - abOverlap;
        
        const exclusiveB = sets[1].size - abOverlap;
        
        return {
            exclusives: [exclusiveA, exclusiveB],
            pairwiseExclusives: [],
            centerValue: abOverlap
        };
    }
    
    if (sets.length === 3) {
        const abOverlap = getOverlapSize([sets[0].name, sets[1].name]);
        const acOverlap = getOverlapSize([sets[0].name, sets[2].name]);
        const bcOverlap = getOverlapSize([sets[1].name, sets[2].name]);
        const abcOverlap = getOverlapSize([sets[0].name, sets[1].name, sets[2].name]);
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        const exclusiveA = sets[0].size - abOverlap - acOverlap + abcOverlap;
        const exclusiveB = sets[1].size - abOverlap - bcOverlap + abcOverlap;
        const exclusiveC = sets[2].size - acOverlap - bcOverlap + abcOverlap;
        
        const exclusiveAB = abOverlap - abcOverlap; 
        const exclusiveAC = acOverlap - abcOverlap; 
        const exclusiveBC = bcOverlap - abcOverlap; 
        
        return {
            exclusives: [exclusiveA, exclusiveB, exclusiveC],
            pairwiseExclusives: [exclusiveAB, exclusiveAC, exclusiveBC],
            centerValue: abcOverlap
        };
    }
    
    return { exclusives: [sets[0].size], pairwiseExclusives: [], centerValue: 0 };
};

const drawVennDiagram = () => {
    if (!canvasRef.value) return;

    const canvas = canvasRef.value;
    const ctx = canvas.getContext('2d');
    const width = canvas.width;
    const height = canvas.height;

    
    ctx.clearRect(0, 0, width, height);

    const sets = vennData.value.sets || [];

    if (sets.length === 0) {
        ctx.fillStyle = '#666';
        ctx.font = '14px TT Bells, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('No data available', width / 2, height / 2);
        return;
    }

    
    const { exclusives, pairwiseExclusives, centerValue } = calculateExclusiveValues();

    
    const centerX = width / 2;
    const centerY = height / 2;
    const baseRadius = Math.min(width, height) * 0.25;

    
    if (sets.length === 2) {
        
        const offset = baseRadius * 0.7;
        const leftX = centerX - offset;
        const rightX = centerX + offset;
        
        
        drawCircle(ctx, leftX, centerY, baseRadius, props.colors[0], 0.35);
        drawCircle(ctx, rightX, centerY, baseRadius, props.colors[1], 0.35);
        
        
        const leftOnlyX = leftX - baseRadius * 0.45;
        const rightOnlyX = rightX + baseRadius * 0.45;
        
        
        
        drawLabelWithBackground(ctx, sets[0].name, exclusives[0], leftOnlyX, centerY, props.colors[0]);
        
        
        drawLabelWithBackground(ctx, sets[1].name, exclusives[1], rightOnlyX, centerY, props.colors[1]);
        
        
        if (centerValue > 0) {
            drawValueLabel(ctx, centerValue, centerX, centerY);
        }
        
        
        drawTotalLabels(ctx, sets, width, height);
        
    } else if (sets.length === 3) {
        
        const offset = baseRadius * 0.65;
        const topY = centerY - offset * 0.6;
        const bottomY = centerY + offset * 0.6;
        const leftX = centerX - offset * 0.85;
        const rightX = centerX + offset * 0.85;
        
        
        drawCircle(ctx, centerX, topY, baseRadius, props.colors[0], 0.35);
        drawCircle(ctx, leftX, bottomY, baseRadius, props.colors[1], 0.35);
        drawCircle(ctx, rightX, bottomY, baseRadius, props.colors[2], 0.35);
        
        
        
        drawLabelWithBackground(ctx, sets[0].name, exclusives[0], centerX, topY - baseRadius * 0.4, props.colors[0]);
        
        
        drawLabelWithBackground(ctx, sets[1].name, exclusives[1], leftX - baseRadius * 0.35, bottomY + baseRadius * 0.35, props.colors[1]);
        
        
        drawLabelWithBackground(ctx, sets[2].name, exclusives[2], rightX + baseRadius * 0.35, bottomY + baseRadius * 0.35, props.colors[2]);
        
        
        
        if (pairwiseExclusives[0] > 0) {
            drawValueLabel(ctx, pairwiseExclusives[0], centerX - offset * 0.45, centerY - offset * 0.15);
        }
        
        
        if (pairwiseExclusives[1] > 0) {
            drawValueLabel(ctx, pairwiseExclusives[1], centerX + offset * 0.45, centerY - offset * 0.15);
        }
        
        
        if (pairwiseExclusives[2] > 0) {
            drawValueLabel(ctx, pairwiseExclusives[2], centerX, centerY + offset * 0.55);
        }
        
        
        if (centerValue > 0) {
            drawValueLabel(ctx, centerValue, centerX, centerY);
        }
        
        
        drawTotalLabels(ctx, sets, width, height);
        
    } else {
        
        drawCircle(ctx, centerX, centerY, baseRadius, props.colors[0], 0.35);
        drawLabelWithBackground(ctx, sets[0].name, sets[0].size, centerX, centerY, props.colors[0]);
    }
};

const drawCircle = (ctx, x, y, radius, color, alpha) => {
    ctx.globalAlpha = alpha;
    ctx.fillStyle = color;
    ctx.beginPath();
    ctx.arc(x, y, radius, 0, 2 * Math.PI);
    ctx.fill();
    
    ctx.globalAlpha = 1;
    ctx.strokeStyle = color;
    ctx.lineWidth = 2.5;
    ctx.stroke();
};

const drawLabelWithBackground = (ctx, name, value, x, y, color) => {
    ctx.globalAlpha = 1;
    
    
    ctx.fillStyle = '#1e293b';
    ctx.font = 'bold 14px TT Bells, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(name, x, y - 10);
    
    
    if (value !== null && value !== undefined) {
        const valueStr = value.toString();
        const textWidth = ctx.measureText(valueStr).width;
        
        
        ctx.fillStyle = 'rgba(255, 255, 255, 0.8)';
        ctx.beginPath();
        ctx.roundRect(x - textWidth/2 - 6, y + 4, textWidth + 12, 22, 4);
        ctx.fill();
        
        
        ctx.fillStyle = color;
        ctx.font = 'bold 16px TT Bells, sans-serif';
        ctx.fillText(valueStr, x, y + 15);
    }
};

const drawValueLabel = (ctx, value, x, y) => {
    ctx.globalAlpha = 1;
    
    const valueStr = value.toString();
    const textWidth = ctx.measureText(valueStr).width;
    
    
    ctx.fillStyle = 'rgba(255, 255, 255, 0.9)';
    ctx.beginPath();
    ctx.roundRect(x - textWidth/2 - 8, y - 12, textWidth + 16, 24, 6);
    ctx.fill();
    
    
    ctx.strokeStyle = '#94a3b8';
    ctx.lineWidth = 1;
    ctx.stroke();
    
    
    ctx.fillStyle = '#1e293b';
    ctx.font = 'bold 14px TT Bells, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(valueStr, x, y);
};

const drawTotalLabels = (ctx, sets, width, height) => {
    ctx.globalAlpha = 1;
    ctx.fillStyle = '#64748b';
    ctx.font = '11px TT Bells, sans-serif';
    ctx.textAlign = 'center';
    
    const totalText = sets.map(s => `${s.name}: ${s.size}`).join('  |  ');
    ctx.fillText(`Totals: ${totalText}`, width / 2, height - 15);
};

const downloadChart = () => {
    if (canvasRef.value) {
        const link = document.createElement('a');
        link.href = canvasRef.value.toDataURL('image/png');
        link.download = `VennDiagram-${props.title || 'Export'}.png`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
};

onMounted(() => {
    nextTick(() => {
        drawVennDiagram();
    });
});

watch(() => props.chartData, () => {
    nextTick(() => {
        drawVennDiagram();
    });
}, { deep: true });

defineExpose({ downloadChart });
</script>

<template>
    <div class="w-full flex flex-col items-center" :style="{ minHeight: height + 'px' }">
        <canvas 
            ref="canvasRef" 
            :width="600" 
            :height="height"
            class="max-w-full"
        ></canvas>
        
        
        <div class="mt-2 text-xs text-gray-500 text-center">
            <p>Nilai di dalam setiap area menunjukkan jumlah eksklusif (hanya di area tersebut)</p>
        </div>
    </div>
</template>
