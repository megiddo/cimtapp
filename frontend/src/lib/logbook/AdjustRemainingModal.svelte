<script lang="ts">
  import ModalSheet from '$lib/ui/ModalSheet.svelte';
  import { portal } from '$lib/ui/portal';
  import { formatMg, parseIuInput } from '$lib/dose';
  import { firstFieldError, type FieldMap } from '$lib/payload';
  import { adjustVialRemaining } from '$lib/repositories/vials';
  import { runDomainMutation } from '$lib/mutations/runDomainMutation';
  import { formatMgLeft } from './remaining';
  import type { VialSummary } from './types';

  type Props = {
    open: boolean;
    vial: VialSummary | null;
    onclose: () => void;
    onsaved: () => void;
  };

  let { open, vial, onclose, onsaved }: Props = $props();

  let mgLeftText = $state('');
  let pending = $state(false);
  let fields = $state<FieldMap>({});

  const mgLeft = $derived(parseIuInput(mgLeftText));

  $effect(() => {
    if (!open || vial === null) {
      return;
    }
    mgLeftText = String(vial.mg_left);
    fields = {};
  });

  async function onSubmit(event: SubmitEvent) {
    event.preventDefault();
    if (vial === null || mgLeft === null) {
      return;
    }
    pending = true;
    const outcome = await runDomainMutation(() => adjustVialRemaining(vial.id, mgLeft));
    pending = false;
    if (outcome.kind === 'ok') {
      onsaved();
      onclose();
      return;
    }
    if (outcome.kind === 'offline') {
      return;
    }
    fields = outcome.fields;
  }
</script>

{#if open && vial !== null}
  <div use:portal>
    <ModalSheet title="Adjust remaining" titleId="adjust-remaining-title" onclose={onclose}>
      <form class="auth-form" onsubmit={onSubmit}>
        <p class="muted">{vial.display_name} · {formatMgLeft(vial.mg_left, vial.concentration_mg_per_ml)} of {formatMg(vial.peptide_mg)} mg</p>
        <label>
          Remaining mg
          <input inputmode="decimal" bind:value={mgLeftText} disabled={pending} autocomplete="off" />
          {#if firstFieldError(fields, 'mg_left')}
            <span class="field-error">{firstFieldError(fields, 'mg_left')}</span>
          {/if}
        </label>
        <p class="muted">Correct the remainder after a spill, a bad draw, or a recount. Logged doses stay as they are.</p>
        <button type="submit" disabled={pending || mgLeft === null}
          >{pending ? 'Saving…' : 'Save'}</button
        >
        <button type="button" class="secondary" disabled={pending} onclick={onclose}>Cancel</button>
      </form>
    </ModalSheet>
  </div>
{/if}
