#include <stdio.h>
#include <sys/time.h>

#define MAX 100

void insertionSort(int arr[], int n) {
    int i, key, j;
    for (i = 1; i < n; i++) {
        key = arr[i];
        j = i - 1;
        while (j >= 0 && arr[j] > key) {
            arr[j + 1] = arr[j];
            j = j - 1;
        }
        arr[j + 1] = key;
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

    insertionSort(arr, n);

    // End time
    gettimeofday(&tt,&tz);
    t2 = tt.tv_usec;

    printf("sorted array is:");
    for(i=0;i<n;i++){
    	printf("%d\n",arr[i]);
    }
    printf("\n");
    printf("time taken:%d\n",t2-t1);
    return 0;
}

