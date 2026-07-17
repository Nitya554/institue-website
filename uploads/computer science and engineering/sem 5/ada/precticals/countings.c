//practical 9,Counting Sort
//Bhagat Mehjabin,230450131006

#include <stdio.h>
#include <sys/time.h>
#define max 100

void countingsort(int a[],int b[],int k,int n){
    int c[max],i,j;

    for(i=0;i<=k;i++){
        c[i]=0;
    }

    for(j=0;j<n;j++){
        c[a[j]]=c[a[j]]+1;    
    }

    
    for(i=1;i<=k;i++){
        c[i]=c[i]+c[i-1];
    }

    for(j=n-1;j>=0;j--){
        b[c[a[j]]-1]=a[j];
        c[a[j]]=c[a[j]]-1;
    }
}

int main(){
    int a[max],b[max],n,i,k=0;
    struct timeval tt;
    struct timezone tz;
    long t1,t2;

    printf("Enter number of elements: ");
    scanf("%d", &n);  

    printf("Enter %d elements:\n", n);
    for(i=0;i<n;i++){
        scanf("%d", &a[i]);
        if(a[i]>k)
            k=a[i];  
    }
	// Start time
       gettimeofday(&tt, &tz);
      t1 = tt.tv_usec;

     countingsort(a,b,k,n);
      // End time
      gettimeofday(&tt,&tz);
      t2 = tt.tv_usec;
      
    printf("Sorted array is: ");
    for(i=0;i<n;i++){
        printf("%d ", b[i]);
    }
    printf("\n");
    printf("Time taken: %d\n", t2 - t1);

    return 0;
}

