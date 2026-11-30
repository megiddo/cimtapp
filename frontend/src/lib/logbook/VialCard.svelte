<script lang="ts">
  import { formatMgLeft, perPersonDrawLine } from './remaining';
  import type { VialSummary } from './types';

  type Props = {
    vial: VialSummary;
    onreplace: () => void;
    onadjust: () => void;
  };

  let { vial, onreplace, onadjust }: Props = $props();

  const personLine = $derived(perPersonDrawLine(vial.people));
  const lid = $derived(vial.lid_color_name === '' ? 'No lid color' : vial.lid_color_name);
</script>

<article class="card vial-card">
  <div>
    <strong>{vial.display_name}</strong>
  </div>
  <div class="label-chip">{lid}</div>
  <div><strong>{formatMgLeft(vial.mg_left, vial.concentration_mg_per_ml)}</strong></div>
  {#if personLine}
    <div class="muted">{personLine}</div>
  {/if}
  <button type="button" class="chip" onclick={onreplace}>Replace</button>
  <button type="button" class="chip" onclick={onadjust}>Adjust remaining</button>
</article>

<style>
  .vial-card {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    padding: 1rem;
    margin-bottom: 0.75rem;
  }
</style>