async function approvePlanRequest(id) {
    try {
        const res = await fetch(`/admin/plan-requests/${id}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });

        if (!res.ok) throw new Error("Server error");

        // Approve ہونے کے بعد direct dashboard پر redirect
        window.location.href = "/dashboard";
    } catch (err) {
        console.error(err);
        alert("Failed to approve plan request.");
    }
}

async function rejectPlanRequest(id) {
    try {
        const res = await fetch(`/admin/plan-requests/${id}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });

        if (!res.ok) throw new Error("Server error");

        // Reject ہونے کے بعد بھی direct dashboard پر redirect
        window.location.href = "/dashboard";
    } catch (err) {
        console.error(err);
        alert("Failed to reject plan request.");
    }
}



