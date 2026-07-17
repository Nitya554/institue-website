#include <stdio.h>
#include <sys/time.h>

#define MAX 100

void selectionSort(int arr[], int n) {
    int i, j, min_idx, temp;

    for (i = 0; i < n - 1; i++) {
        min_idx = i;
        for (j = i + 1; j < n; j++) {
            if (arr[j] < arr[min_idx])
                min_idx = j;
        }

        // Swap
        temp = arr[min_idx];
        arr[min_idx] = arr[i];
        arr[i] = temp;
    }
}

int main() {
    int arr[MAX], n, i;

    struct timeval tt;
    struct timezone tz;
    long t1,t2;

    printf("Enter number of elements: ");
    scanf("%d", &n);

    printf("Enter %d integers:\n", n);
    for (i = 0; i < n; i++) {
        scanf("%d", &arr[i]);
    }

    // Start time
    gettimeofday(&tt, &tz);
     t1 = tt.tv_usec;
     
    selectionSort(arr, n);

    // End time
    gettimeofday(&tt, &tz);
   t2 = tt.tv_usec;
     
    printf("Sorted array is: ");
    for (i = 0; i < n; i++) {
        printf("%d ", arr[i]);
    }
    printf("\n");
    printf("Time taken:\n",t2-t1);

    return 0;
}
